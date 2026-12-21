import 'package:flutter/material.dart';
import 'package:google_fonts/google_fonts.dart';

import 'app_colors.dart';

/// Tema oscuro de la app, igualado al diseño "Noche" de la web (estilo
/// Linear/Vercel): fondo casi negro, superficies zinc frías, esquinas
/// sobrias (10–12), bordes translúcidos, botones planos sin glow y el
/// naranja solo para la acción principal.
///
/// Fuente: Geist (vía google_fonts, se descarga en el primer arranque y
/// queda cacheada), la misma de la web. Color de marca: [AppColors.brand].
class AppTheme {
  AppTheme._();

  static ThemeData get dark {
    final base = ThemeData.dark(useMaterial3: true);

    // No es const: el outline usa el borde translúcido (no-const) de AppColors.
    final colorScheme = ColorScheme.dark(
      brightness: Brightness.dark,
      primary: AppColors.brand,
      onPrimary: Colors.white,
      secondary: AppColors.brandLight,
      onSecondary: Colors.white,
      surface: AppColors.surface,
      onSurface: AppColors.textPrimary,
      error: AppColors.error,
      onError: Colors.white,
      outline: AppColors.border,
    );

    // Aplica Geist a toda la jerarquía tipográfica, con tracking negativo en
    // los títulos (como la web: h1–h3 con letter-spacing apretado).
    final geist = GoogleFonts.geistTextTheme(base.textTheme).apply(
      bodyColor: AppColors.textPrimary,
      displayColor: AppColors.textPrimary,
    );
    TextStyle? apretado(TextStyle? t, double ls) =>
        t?.copyWith(letterSpacing: ls, fontWeight: FontWeight.w600);
    final textTheme = geist.copyWith(
      displayLarge: apretado(geist.displayLarge, -1.2),
      displayMedium: apretado(geist.displayMedium, -1.0),
      displaySmall: apretado(geist.displaySmall, -0.8),
      headlineLarge: apretado(geist.headlineLarge, -0.7),
      headlineMedium: apretado(geist.headlineMedium, -0.6),
      headlineSmall: apretado(geist.headlineSmall, -0.5),
      titleLarge: apretado(geist.titleLarge, -0.4),
      titleMedium: geist.titleMedium?.copyWith(letterSpacing: -0.2),
    );

    return base.copyWith(
      colorScheme: colorScheme,
      scaffoldBackgroundColor: AppColors.background,
      canvasColor: AppColors.background,
      textTheme: textTheme,
      primaryColor: AppColors.brand,

      // ---- AppBar ----
      appBarTheme: AppBarTheme(
        backgroundColor: AppColors.background,
        foregroundColor: AppColors.textPrimary,
        elevation: 0,
        centerTitle: false,
        titleTextStyle: GoogleFonts.geist(
          color: AppColors.textPrimary,
          fontSize: 19,
          fontWeight: FontWeight.w600,
          letterSpacing: -0.4,
        ),
      ),

      // ---- Tarjetas (zinc-900, radio 12, borde translúcido) ----
      cardTheme: CardThemeData(
        color: AppColors.card,
        elevation: 0,
        margin: EdgeInsets.zero,
        shape: RoundedRectangleBorder(
          borderRadius: BorderRadius.circular(12),
          side: BorderSide(color: AppColors.border),
        ),
      ),

      // ---- Botón principal (naranja plano, radio 10, sin glow) ----
      elevatedButtonTheme: ElevatedButtonThemeData(
        style: ElevatedButton.styleFrom(
          backgroundColor: AppColors.brand,
          foregroundColor: Colors.white,
          disabledBackgroundColor: AppColors.surfaceVariant,
          disabledForegroundColor: AppColors.textMuted,
          minimumSize: const Size.fromHeight(52),
          elevation: 0,
          shadowColor: Colors.transparent,
          shape: RoundedRectangleBorder(
            borderRadius: BorderRadius.circular(10),
          ),
          textStyle: GoogleFonts.geist(
            fontSize: 15,
            fontWeight: FontWeight.w500,
          ),
        ),
      ),

      // ---- Botón de texto (ghost) ----
      textButtonTheme: TextButtonThemeData(
        style: TextButton.styleFrom(
          foregroundColor: AppColors.brand,
          textStyle: GoogleFonts.geist(
            fontSize: 15,
            fontWeight: FontWeight.w500,
          ),
        ),
      ),

      // ---- Botón secundario (con borde) ----
      outlinedButtonTheme: OutlinedButtonThemeData(
        style: OutlinedButton.styleFrom(
          foregroundColor: AppColors.textPrimary,
          backgroundColor: AppColors.surfaceVariant,
          side: BorderSide(color: AppColors.border),
          minimumSize: const Size.fromHeight(52),
          shape: RoundedRectangleBorder(
            borderRadius: BorderRadius.circular(10),
          ),
          textStyle: GoogleFonts.geist(
            fontSize: 15,
            fontWeight: FontWeight.w500,
          ),
        ),
      ),

      // ---- Campos de texto (fill zinc-800, foco naranja brand-400) ----
      inputDecorationTheme: InputDecorationTheme(
        filled: true,
        fillColor: AppColors.inputFill,
        hintStyle: const TextStyle(color: AppColors.textMuted),
        labelStyle: const TextStyle(color: AppColors.textSecondary),
        prefixIconColor: AppColors.textSecondary,
        contentPadding: const EdgeInsets.symmetric(horizontal: 16, vertical: 14),
        border: OutlineInputBorder(
          borderRadius: BorderRadius.circular(10),
          borderSide: BorderSide.none,
        ),
        enabledBorder: OutlineInputBorder(
          borderRadius: BorderRadius.circular(10),
          borderSide: BorderSide(color: AppColors.border),
        ),
        focusedBorder: OutlineInputBorder(
          borderRadius: BorderRadius.circular(10),
          borderSide: const BorderSide(color: AppColors.brandLight, width: 1.5),
        ),
        errorBorder: OutlineInputBorder(
          borderRadius: BorderRadius.circular(10),
          borderSide: const BorderSide(color: AppColors.error),
        ),
      ),

      // ---- Varios ----
      dividerTheme: DividerThemeData(
        color: AppColors.border,
        thickness: 1,
        space: 1,
      ),
      chipTheme: ChipThemeData(
        backgroundColor: AppColors.surfaceVariant,
        // Como en la web: el chip elegido va en blanco, no en naranja.
        selectedColor: AppColors.textPrimary,
        labelStyle: const TextStyle(color: AppColors.textPrimary),
        side: BorderSide.none,
        shape: RoundedRectangleBorder(
          borderRadius: BorderRadius.circular(999),
        ),
      ),
      bottomNavigationBarTheme: const BottomNavigationBarThemeData(
        backgroundColor: AppColors.surface,
        selectedItemColor: AppColors.brand,
        unselectedItemColor: AppColors.textSecondary,
        type: BottomNavigationBarType.fixed,
        elevation: 0,
      ),
      progressIndicatorTheme: const ProgressIndicatorThemeData(
        color: AppColors.brand,
      ),
      snackBarTheme: SnackBarThemeData(
        backgroundColor: AppColors.surfaceVariant,
        elevation: 0,
        contentTextStyle: const TextStyle(color: AppColors.textPrimary),
        behavior: SnackBarBehavior.floating,
        shape: RoundedRectangleBorder(
          borderRadius: BorderRadius.circular(10),
          side: BorderSide(color: AppColors.border),
        ),
      ),
    );
  }
}
