import 'dart:math' as math;
import 'dart:ui' show PathMetric;

import 'package:flutter/material.dart';

import '../../../core/theme/app_colors.dart';

/// Cómo se comporta la [EscenaDomicilio].
enum ModoEscena {
  /// Domicilio completo en bucle: la moto sale, llega y aparece el check
  /// verde en la casa (estados vacíos, pantallas de bienvenida).
  ciclo,

  /// El restaurante cocina: sale humo y la moto espera en la puerta.
  preparando,

  /// La moto recorre la ruta hasta la casa una y otra vez.
  enCamino,

  /// Pedido entregado: la ruta completa en naranja y el check en la casa.
  entregado,

  /// Todo quieto: moto estacionada, sin humo (domiciliario no disponible).
  quieto,
}

/// Escena de un domicilio dibujada a mano: **restaurante → ruta → casa**, con
/// una moto que la recorre. Es la versión Flutter de
/// `partials/escena-domicilio` de la web (misma ruta, mismos colores), para que
/// la app y la web cuenten lo mismo.
///
/// Todo pintura (sin imágenes ni red). Ocupa el ancho disponible con
/// proporción 360 × 112, igual que el SVG de la web.
class EscenaDomicilio extends StatefulWidget {
  final ModoEscena modo;

  const EscenaDomicilio({super.key, this.modo = ModoEscena.ciclo});

  @override
  State<EscenaDomicilio> createState() => _EscenaDomicilioState();
}

class _EscenaDomicilioState extends State<EscenaDomicilio>
    with SingleTickerProviderStateMixin {
  late final AnimationController _ctrl;

  Duration get _duracion => widget.modo == ModoEscena.enCamino
      ? const Duration(seconds: 11)
      : const Duration(seconds: 9);

  @override
  void initState() {
    super.initState();
    _ctrl = AnimationController(vsync: this, duration: _duracion);
    _arrancar();
  }

  @override
  void didUpdateWidget(EscenaDomicilio old) {
    super.didUpdateWidget(old);
    if (old.modo != widget.modo) {
      _ctrl.duration = _duracion;
      _arrancar();
    }
  }

  /// En "quieto" y "entregado" no hay nada que mover: se ahorra batería.
  void _arrancar() {
    if (widget.modo == ModoEscena.quieto ||
        widget.modo == ModoEscena.entregado) {
      _ctrl.stop();
    } else if (!_ctrl.isAnimating) {
      _ctrl.repeat();
    }
  }

  @override
  void dispose() {
    _ctrl.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    return AspectRatio(
      aspectRatio: 360 / 112,
      child: RepaintBoundary(
        child: AnimatedBuilder(
          animation: _ctrl,
          builder: (context, _) =>
              CustomPaint(painter: _PintorEscena(widget.modo, _ctrl.value)),
        ),
      ),
    );
  }
}

class _PintorEscena extends CustomPainter {
  final ModoEscena modo;
  final double t; // 0..1 dentro del ciclo

  _PintorEscena(this.modo, this.t);

  // Paleta (los mismos tonos del SVG de la web).
  static const _ruta = Color(0xFF3F3F46);
  static const _muro = Color(0xFF1C1C20);
  static const _borde = Color(0xFF52525B);
  static const _luz = Color(0xFFFBBF24);
  static const _gris = Color(0xFFA1A1AA);

  /// Suavizado tipo ease-in-out (como el keySplines de la web).
  static double _suave(double x) =>
      x < 0.5 ? 4 * x * x * x : 1 - math.pow(-2 * x + 2, 3) / 2;

  /// Avance de la moto sobre la ruta (0..1): viaja el 75 % del ciclo y
  /// espera en la casa el resto.
  double get _avance => _suave((t / 0.75).clamp(0.0, 1.0));

  @override
  void paint(Canvas canvas, Size size) {
    // Se dibuja en el sistema 360×112 del SVG y se escala al tamaño real.
    canvas.save();
    canvas.scale(size.width / 360, size.height / 112);

    final ruta = Path()
      ..moveTo(34, 92)
      ..cubicTo(92, 92, 96, 46, 156, 48)
      ..cubicTo(216, 50, 236, 96, 286, 78)
      ..cubicTo(318, 66, 318, 44, 330, 44);
    final metrica = ruta.computeMetrics().first;

    // Ruta punteada de fondo.
    final punteada = Paint()
      ..color = _ruta
      ..strokeWidth = 1.5
      ..style = PaintingStyle.stroke
      ..strokeCap = StrokeCap.round;
    for (double d = 0; d < metrica.length; d += 8) {
      canvas.drawPath(metrica.extractPath(d, d + 3), punteada);
    }

    // Trazo naranja recorrido.
    final recorrido = switch (modo) {
      ModoEscena.ciclo || ModoEscena.enCamino => _avance,
      ModoEscena.entregado => 1.0,
      _ => 0.0,
    };
    final opTrazo = modo == ModoEscena.ciclo && t > 0.86
        ? (1 - (t - 0.86) / 0.09).clamp(0.0, 1.0)
        : 1.0;
    if (recorrido > 0) {
      canvas.drawPath(
        metrica.extractPath(0, metrica.length * recorrido),
        Paint()
          ..color = Brand.c500.withValues(alpha: opTrazo)
          ..strokeWidth = 2
          ..style = PaintingStyle.stroke
          ..strokeCap = StrokeCap.round,
      );
    }

    _restaurante(canvas);
    _casa(canvas);
    _moto(canvas, metrica);

    canvas.restore();
  }

  void _restaurante(Canvas canvas) {
    canvas.save();
    canvas.translate(34, 92);

    // Humo de cocina: tres hilos que suben y bajan.
    if (modo != ModoEscena.quieto) {
      final humo = Paint()
        ..color = _gris.withValues(
          alpha: modo == ModoEscena.preparando ? 0.9 : 0.5,
        )
        ..strokeWidth = 1.3
        ..style = PaintingStyle.stroke
        ..strokeCap = StrokeCap.round;
      final fase = t * 2 * math.pi * (_duracionSeg / 1.7);
      for (final (x, desfase) in [(-5.0, 0.0), (1.0, 1.6), (7.0, 3.1)]) {
        final dy = 2 * math.sin(fase + desfase);
        canvas.drawPath(
          Path()
            ..moveTo(x, -27 + dy)
            ..quadraticBezierTo(x - 2.5, -30 + dy, x, -33 + dy)
            ..quadraticBezierTo(x + 2.5, -36 + dy, x, -39 + dy),
          humo,
        );
      }
    }

    // Local: muro, toldo naranja con rayas, ventanas encendidas y puerta.
    final rr = RRect.fromLTRBR(-12, -21, 12, -2, const Radius.circular(1.5));
    canvas.drawRRect(rr, Paint()..color = _muro);
    canvas.drawRRect(
      rr,
      Paint()
        ..color = _borde
        ..style = PaintingStyle.stroke
        ..strokeWidth = 1,
    );
    canvas.drawPath(
      Path()
        ..moveTo(-14, -22)
        ..lineTo(14, -22)
        ..lineTo(12, -15)
        ..lineTo(-12, -15)
        ..close(),
      Paint()..color = Brand.c500,
    );
    final rayas = Paint()
      ..color = AppColors.background.withValues(alpha: 0.45)
      ..strokeWidth = 1.3;
    canvas.drawLine(const Offset(-7, -22), const Offset(-6.4, -15), rayas);
    canvas.drawLine(const Offset(0, -22), const Offset(0, -15), rayas);
    canvas.drawLine(const Offset(7, -22), const Offset(6.4, -15), rayas);
    final ventana = Paint()
      ..color = _luz.withValues(alpha: modo == ModoEscena.quieto ? 0.35 : 0.85);
    canvas.drawRRect(
      RRect.fromLTRBR(-9.5, -12, -4.5, -8, const Radius.circular(0.6)),
      ventana,
    );
    canvas.drawRRect(
      RRect.fromLTRBR(4.5, -12, 9.5, -8, const Radius.circular(0.6)),
      ventana,
    );
    canvas.drawRRect(
      RRect.fromLTRBR(-2.5, -10, 2.5, -2, const Radius.circular(1)),
      Paint()..color = AppColors.background,
    );
    canvas.restore();
  }

  void _casa(Canvas canvas) {
    canvas.save();
    canvas.translate(330, 44);
    final llego = switch (modo) {
      ModoEscena.ciclo => t > 0.75 && t < 0.95,
      ModoEscena.entregado => true,
      _ => false,
    };

    final muro = RRect.fromLTRBR(-10, -12, 10, 0, const Radius.circular(1));
    canvas.drawRRect(muro, Paint()..color = _muro);
    canvas.drawRRect(
      muro,
      Paint()
        ..color = _gris
        ..style = PaintingStyle.stroke
        ..strokeWidth = 1,
    );
    canvas.drawPath(
      Path()
        ..moveTo(-13, -11)
        ..lineTo(0, -22)
        ..lineTo(13, -11),
      Paint()
        ..color = AppColors.textPrimary
        ..style = PaintingStyle.stroke
        ..strokeWidth = 1.8
        ..strokeJoin = StrokeJoin.round
        ..strokeCap = StrokeCap.round,
    );
    canvas.drawRRect(
      RRect.fromLTRBR(-2.5, -7.5, 2.5, 0, const Radius.circular(0.6)),
      Paint()..color = AppColors.background,
    );
    canvas.drawRRect(
      RRect.fromLTRBR(-8, -9, -4, -5.5, const Radius.circular(0.5)),
      Paint()..color = _ruta,
    );
    canvas.drawRRect(
      RRect.fromLTRBR(4, -9, 8, -5.5, const Radius.circular(0.5)),
      Paint()..color = llego ? _luz : _ruta,
    );

    // Check verde al recibir el pedido.
    if (llego) {
      double op = 1;
      if (modo == ModoEscena.ciclo) {
        op =
            ((t - 0.75) / 0.04).clamp(0.0, 1.0) *
            (1 - ((t - 0.91) / 0.04).clamp(0.0, 1.0));
      }
      canvas.save();
      canvas.translate(13, -21);
      canvas.drawCircle(
        Offset.zero,
        5.5,
        Paint()..color = AppColors.success.withValues(alpha: op),
      );
      canvas.drawPath(
        Path()
          ..moveTo(-2.4, 0.1)
          ..lineTo(-0.6, 1.9)
          ..lineTo(2.6, -1.6),
        Paint()
          ..color = AppColors.background.withValues(alpha: op)
          ..style = PaintingStyle.stroke
          ..strokeWidth = 1.5
          ..strokeCap = StrokeCap.round
          ..strokeJoin = StrokeJoin.round,
      );
      canvas.restore();
    }
    canvas.restore();
  }

  void _moto(Canvas canvas, PathMetric metrica) {
    final enRuta = modo == ModoEscena.ciclo || modo == ModoEscena.enCamino;

    Offset pos;
    double angulo = 0;
    double op = 1;
    if (enRuta) {
      final tg = metrica.getTangentForOffset(metrica.length * _avance)!;
      pos = tg.position;
      angulo = math.atan2(tg.vector.dy, tg.vector.dx);
      // Aparece al salir y se desvanece después de llegar.
      op =
          (t / 0.04).clamp(0.0, 1.0) *
          (1 - ((t - 0.76) / 0.08).clamp(0.0, 1.0));
    } else if (modo == ModoEscena.entregado) {
      pos = const Offset(312, 50);
    } else {
      pos = const Offset(66, 92); // estacionada junto al restaurante
    }
    if (op <= 0) return;

    final andando = enRuta;
    // Rebote leve mientras avanza.
    final rebote = andando ? math.sin(t * 2 * math.pi * 14) * 0.6 : 0.0;

    canvas.save();
    canvas.translate(pos.dx, pos.dy + rebote);
    canvas.rotate(angulo);
    canvas.scale(1.05);

    final capa = Paint()..color = Colors.white.withValues(alpha: op);
    canvas.saveLayer(null, Paint()..color = Colors.white.withValues(alpha: op));

    // Líneas de velocidad detrás.
    if (andando) {
      final lineas = Paint()
        ..color = _gris.withValues(alpha: 0.6)
        ..strokeWidth = 1
        ..strokeCap = StrokeCap.round;
      canvas.drawLine(const Offset(-20, -9), const Offset(-14, -9), lineas);
      canvas.drawLine(const Offset(-22, -5), const Offset(-15, -5), lineas);
    }

    // Ruedas.
    final rueda = Paint()
      ..color = AppColors.textPrimary
      ..style = PaintingStyle.stroke
      ..strokeWidth = 1.6;
    canvas.drawCircle(const Offset(-8, -3), 3.2, rueda);
    canvas.drawCircle(const Offset(8, -3), 3.2, rueda);
    // Chasis.
    canvas.drawPath(
      Path()
        ..moveTo(-8, -3)
        ..lineTo(-3, -8)
        ..lineTo(5, -8)
        ..lineTo(8, -3),
      Paint()
        ..color = AppColors.textPrimary
        ..style = PaintingStyle.stroke
        ..strokeWidth = 1.6
        ..strokeJoin = StrokeJoin.round,
    );
    // Caja de domicilios naranja.
    canvas.drawRRect(
      RRect.fromLTRBR(-12, -16, -3, -8, const Radius.circular(1.2)),
      Paint()..color = Brand.c500,
    );
    // Manubrio y piloto.
    canvas.drawLine(
      const Offset(5, -8),
      const Offset(7, -13),
      Paint()
        ..color = AppColors.textPrimary
        ..strokeWidth = 1.4
        ..strokeCap = StrokeCap.round,
    );
    canvas.drawLine(
      const Offset(0, -8),
      const Offset(2, -15),
      Paint()
        ..color = _gris
        ..strokeWidth = 2.4
        ..strokeCap = StrokeCap.round,
    );
    canvas.drawCircle(
      const Offset(2.6, -17.5),
      2.6,
      capa..color = AppColors.textPrimary,
    );
    canvas.restore(); // saveLayer
    canvas.restore();
  }

  double get _duracionSeg => modo == ModoEscena.enCamino ? 11 : 9;

  @override
  bool shouldRepaint(_PintorEscena old) => old.t != t || old.modo != modo;
}
