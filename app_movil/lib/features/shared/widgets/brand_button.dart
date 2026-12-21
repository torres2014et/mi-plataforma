import 'package:flutter/material.dart';

import '../../../core/theme/app_colors.dart';

/// Botón primario de marca, igual que el `.btn-primary` de la web en el
/// diseño "Noche": naranja plano (sin degradado, sin glow ni brillo), esquinas
/// de 10, texto medio y un leve hundimiento al presionar.
///
/// Soporta ícono, estado de carga y ancho completo, para reemplazar los CTAs
/// principales sin perder funcionalidad.
class BrandButton extends StatefulWidget {
  final String label;

  /// Si es null (o [cargando] es true), el botón se ve deshabilitado.
  final VoidCallback? onPressed;
  final IconData? icono;
  final bool cargando;

  /// Ocupa todo el ancho disponible (CTA de pantalla). Por defecto true.
  final bool expandir;

  const BrandButton({
    super.key,
    required this.label,
    required this.onPressed,
    this.icono,
    this.cargando = false,
    this.expandir = true,
  });

  @override
  State<BrandButton> createState() => _BrandButtonState();
}

class _BrandButtonState extends State<BrandButton> {
  bool _presionado = false;

  @override
  Widget build(BuildContext context) {
    final habilitado = widget.onPressed != null && !widget.cargando;

    return GestureDetector(
      onTapDown: habilitado ? (_) => setState(() => _presionado = true) : null,
      onTapUp: habilitado ? (_) => setState(() => _presionado = false) : null,
      onTapCancel: habilitado
          ? () => setState(() => _presionado = false)
          : null,
      onTap: habilitado ? widget.onPressed : null,
      child: AnimatedScale(
        scale: _presionado ? 0.98 : 1,
        duration: const Duration(milliseconds: 120),
        curve: Curves.easeOut,
        child: AnimatedOpacity(
          opacity: habilitado ? 1 : 0.5,
          duration: const Duration(milliseconds: 150),
          child: AnimatedContainer(
            duration: const Duration(milliseconds: 150),
            width: widget.expandir ? double.infinity : null,
            height: 52,
            padding: const EdgeInsets.symmetric(horizontal: 20),
            alignment: Alignment.center,
            decoration: BoxDecoration(
              color: _presionado ? Brand.c400 : Brand.c500,
              borderRadius: BorderRadius.circular(10),
            ),
            child: widget.cargando
                ? const SizedBox(
                    height: 20,
                    width: 20,
                    child: CircularProgressIndicator(
                      strokeWidth: 2.2,
                      color: Colors.white,
                    ),
                  )
                : Row(
                    mainAxisSize: widget.expandir
                        ? MainAxisSize.max
                        : MainAxisSize.min,
                    mainAxisAlignment: MainAxisAlignment.center,
                    children: [
                      if (widget.icono != null) ...[
                        Icon(widget.icono, color: Colors.white, size: 18),
                        const SizedBox(width: 8),
                      ],
                      Flexible(
                        child: Text(
                          widget.label,
                          overflow: TextOverflow.ellipsis,
                          style: const TextStyle(
                            color: Colors.white,
                            fontWeight: FontWeight.w500,
                            fontSize: 15,
                            letterSpacing: -0.1,
                          ),
                        ),
                      ),
                    ],
                  ),
          ),
        ),
      ),
    );
  }
}
