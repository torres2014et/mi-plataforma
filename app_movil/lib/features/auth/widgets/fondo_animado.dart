import 'dart:math' as math;
import 'dart:ui';

import 'package:flutter/material.dart';

import '../../../core/theme/app_colors.dart';

/// Fondo del login/registro en el estilo "Noche" de la web
/// (`partials/fondo-animado`): fondo casi negro, una **cuadrícula tenue que
/// se desvanece** hacia los bordes y que se desliza muy despacio, y **dos
/// luces suaves** (una naranja de marca y una blanca fría) que derivan detrás.
/// Sin morados ni magentas: el naranja queda como único acento.
///
/// Es todo pintura (sin imágenes ni red), así que funciona offline. El [child]
/// se dibuja encima.
class FondoAnimado extends StatefulWidget {
  final Widget child;

  const FondoAnimado({super.key, required this.child});

  @override
  State<FondoAnimado> createState() => _FondoAnimadoState();
}

class _FondoAnimadoState extends State<FondoAnimado>
    with SingleTickerProviderStateMixin {
  late final AnimationController _ctrl;

  @override
  void initState() {
    super.initState();
    // Ciclo largo: las luces derivan lentamente, no llaman la atención.
    _ctrl = AnimationController(
      vsync: this,
      duration: const Duration(seconds: 24),
    )..repeat();
  }

  @override
  void dispose() {
    _ctrl.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    return Container(
      color: AppColors.background,
      child: Stack(
        fit: StackFit.expand,
        children: [
          // Luces: dos manchas difusas detrás de un blur fuerte.
          RepaintBoundary(
            child: ImageFiltered(
              imageFilter: ImageFilter.blur(sigmaX: 80, sigmaY: 80),
              child: AnimatedBuilder(
                animation: _ctrl,
                builder: (context, _) {
                  final t = _ctrl.value * 2 * math.pi;
                  return Stack(
                    fit: StackFit.expand,
                    children: [
                      // Naranja de marca, arriba a la derecha.
                      _luz(
                        Alignment(
                          0.65 + 0.30 * math.sin(t),
                          -0.90 + 0.20 * math.cos(t),
                        ),
                        Brand.c500,
                        460,
                        0.30,
                      ),
                      // Blanca fría, abajo a la izquierda (movimiento opuesto).
                      _luz(
                        Alignment(
                          -0.70 + 0.30 * math.cos(t),
                          0.80 + 0.20 * math.sin(t),
                        ),
                        AppColors.textPrimary,
                        420,
                        0.07,
                      ),
                    ],
                  );
                },
              ),
            ),
          ),
          // Cuadrícula que se desliza en diagonal y se desvanece en los bordes.
          RepaintBoundary(
            child: ShaderMask(
              blendMode: BlendMode.dstIn,
              shaderCallback: (r) => const RadialGradient(
                center: Alignment(0, -0.35),
                radius: 0.95,
                colors: [Colors.white, Colors.transparent],
              ).createShader(r),
              child: AnimatedBuilder(
                animation: _ctrl,
                builder: (context, _) => CustomPaint(
                  painter: _Cuadricula(_ctrl.value),
                  size: Size.infinite,
                ),
              ),
            ),
          ),
          widget.child,
        ],
      ),
    );
  }

  /// Una luz: círculo con [RadialGradient] que se desvanece en los bordes.
  Widget _luz(Alignment align, Color color, double d, double op) {
    return Align(
      alignment: align,
      child: Container(
        width: d,
        height: d,
        decoration: BoxDecoration(
          shape: BoxShape.circle,
          gradient: RadialGradient(
            colors: [
              color.withValues(alpha: op),
              color.withValues(alpha: 0),
            ],
          ),
        ),
      ),
    );
  }
}

/// Líneas de 1 px cada 36 px, blanco al 5 %, desplazadas una celda por ciclo.
class _Cuadricula extends CustomPainter {
  final double avance;

  _Cuadricula(this.avance);

  static const _paso = 36.0;

  @override
  void paint(Canvas canvas, Size size) {
    final pincel = Paint()
      ..color = Colors.white.withValues(alpha: 0.05)
      ..strokeWidth = 1;
    final d = avance * _paso;
    for (double x = -_paso + d; x < size.width; x += _paso) {
      canvas.drawLine(Offset(x, 0), Offset(x, size.height), pincel);
    }
    for (double y = -_paso + d; y < size.height; y += _paso) {
      canvas.drawLine(Offset(0, y), Offset(size.width, y), pincel);
    }
  }

  @override
  bool shouldRepaint(_Cuadricula old) => old.avance != avance;
}
