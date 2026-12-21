<?php

use App\Http\Controllers\Admin\UsuarioController as AdminUsuarioController;
use App\Http\Controllers\Cliente\CalificacionController;
use App\Http\Controllers\Cliente\CarritoController;
use App\Http\Controllers\Cliente\PedidoController as ClientePedidoController;
use App\Http\Controllers\Cliente\RestauranteController;
use App\Http\Controllers\Domiciliario\DashboardController as DomiciliarioDashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Restaurante\ConfiguracionController;
use App\Http\Controllers\Restaurante\DashboardController as RestauranteDashboardController;
use App\Http\Controllers\Restaurante\PedidoController as RestaurantePedidoController;
use App\Http\Controllers\Restaurante\ProductoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::middleware(['auth', 'role.redirect'])->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Fase 3 (Paso 3) — token FCM web (push del navegador, cualquier rol).
    Route::post('/fcm-token', [\App\Http\Controllers\FcmTokenController::class, 'store'])->name('fcm-token.store');
    Route::delete('/fcm-token', [\App\Http\Controllers\FcmTokenController::class, 'destroy'])->name('fcm-token.destroy');

    // Chatbot IA (Gemini 2.5 Flash) — disponible para cualquier rol autenticado.
    Route::post('/chatbot/mensaje', [\App\Http\Controllers\ChatbotController::class, 'enviarMensaje'])
        ->middleware('throttle:20,1')
        ->name('chatbot.mensaje');

    // ── CLIENTE ──────────────────────────────────────────────
    Route::middleware('role:cliente')->prefix('cliente')->name('cliente.')->group(function () {
        Route::get('/dashboard', function () {
            $activos = \App\Models\Restaurante::where('activo', true)
                ->withAvg('calificaciones as promedio_estrellas', 'estrellas')
                ->get();
            $totalRestaurantes = $activos->count();
            $activos->each(fn ($r) => $r->setAttribute('estado_horario', $r->estadoHorario()));
            $abiertos = $activos->filter(fn ($r) => $r->estado_horario['abierto_ahora'])->values();

            $pedidosEnCurso = \App\Models\Pedido::where('cliente_id', auth()->id())
                ->whereNotIn('estado', ['entregado', 'cancelado'])
                ->with('restaurante')
                ->latest()
                ->get();
            $pedidoActivo = $pedidosEnCurso->first();

            // "Volver a pedir": restaurantes de sus últimos pedidos entregados (sin repetir).
            $repetir = \App\Models\Pedido::where('cliente_id', auth()->id())
                ->where('estado', 'entregado')
                ->with('restaurante')
                ->latest()->limit(20)->get()
                ->pluck('restaurante')->filter(fn ($r) => $r && $r->activo)
                ->unique('id')->take(3)->values();

            // Sugeridos: abiertos ahora; si no hay ninguno abierto, los mejor calificados.
            $sugeridos = ($abiertos->isNotEmpty() ? $abiertos : $activos->sortByDesc('promedio_estrellas'))
                ->take(6)->values();

            return view('cliente.dashboard', compact(
                'totalRestaurantes', 'pedidoActivo', 'pedidosEnCurso', 'abiertos', 'repetir', 'sugeridos'
            ));
        })->name('dashboard');
        Route::get('/restaurantes', [RestauranteController::class, 'index'])->name('restaurantes.index');
        Route::get('/restaurantes/{restaurante}', [RestauranteController::class, 'show'])->name('restaurantes.show');

        Route::get('/carrito', [CarritoController::class, 'show'])->name('carrito.show');
        Route::post('/carrito/agregar', [CarritoController::class, 'agregar'])->name('carrito.agregar');
        Route::post('/carrito/checkout', [CarritoController::class, 'checkout'])->name('carrito.checkout');
        Route::patch('/carrito/{productoId}', [CarritoController::class, 'actualizar'])->name('carrito.actualizar');
        Route::delete('/carrito/{productoId}', [CarritoController::class, 'eliminar'])->name('carrito.eliminar');

        Route::get('/pedidos', [ClientePedidoController::class, 'index'])->name('pedidos.index');
        Route::get('/pedidos/{pedido}', [ClientePedidoController::class, 'show'])->name('pedidos.show');
        Route::post('/pedidos/{pedido}/calificar', [CalificacionController::class, 'store'])->name('pedidos.calificar');
        Route::post('/pedidos/{pedido}/confirmar', [ClientePedidoController::class, 'confirmarEntrega'])->name('pedidos.confirmar');
    });

    // ── RESTAURANTE ───────────────────────────────────────────
    Route::middleware('role:restaurante')->prefix('restaurante')->name('restaurante.')->group(function () {
        Route::get('/dashboard', [RestauranteDashboardController::class, 'index'])->name('dashboard');
        Route::resource('productos', ProductoController::class)->except(['show']);
        Route::patch('/productos/{producto}/toggle', [ProductoController::class, 'toggleDisponible'])->name('productos.toggle');
        Route::get('/configuracion', [ConfiguracionController::class, 'edit'])->name('configuracion');
        Route::put('/configuracion', [ConfiguracionController::class, 'update'])->name('configuracion.update');

        Route::get('/pedidos', [RestaurantePedidoController::class, 'index'])->name('pedidos.index');
        Route::patch('/pedidos/{pedido}/estado', [RestaurantePedidoController::class, 'updateEstado'])->name('pedidos.updateEstado');
        Route::patch('/pedidos/{pedido}/asignar', [RestaurantePedidoController::class, 'asignarDomiciliario'])->name('pedidos.asignar');
    });

    // ── DOMICILIARIO ──────────────────────────────────────────
    Route::middleware('role:domiciliario')->prefix('domiciliario')->name('domiciliario.')->group(function () {
        Route::get('/dashboard', [DomiciliarioDashboardController::class, 'index'])->name('dashboard');
        Route::patch('/disponibilidad', [DomiciliarioDashboardController::class, 'toggleDisponibilidad'])->name('disponibilidad');
        Route::post('/pedidos/{pedido}/aceptar', [DomiciliarioDashboardController::class, 'aceptar'])->name('pedidos.aceptar');
        // Fase 3 — el domiciliario sale a recoger (avisa al restaurante en vivo).
        Route::post('/pedidos/{pedido}/recoger', [DomiciliarioDashboardController::class, 'recoger'])->name('pedidos.recoger');
        // El domiciliario ya recogió y sale a entregar (en_preparacion → en_camino).
        Route::post('/pedidos/{pedido}/salir', [DomiciliarioDashboardController::class, 'salir'])->name('pedidos.salir');
        Route::post('/pedidos/{pedido}/confirmar', [DomiciliarioDashboardController::class, 'confirmarEntrega'])->name('pedidos.confirmar');
        // Fase 3 — GPS real: el domiciliario web emite su posición en camino.
        Route::post('/pedidos/{pedido}/ubicacion', [DomiciliarioDashboardController::class, 'ubicacion'])->name('pedidos.ubicacion');
    });

    // ── ADMIN ─────────────────────────────────────────────────
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', function () {
            $hoy   = today();
            $stats = [
                'usuarios'     => \App\Models\User::count(),
                'restaurantes' => \App\Models\Restaurante::where('activo', true)->count(),
                'pedidosHoy'   => \App\Models\Pedido::whereDate('created_at', $hoy)->count(),
                'ingresosHoy'  => \App\Models\Pedido::whereDate('created_at', $hoy)
                                    ->where('estado', 'entregado')->sum('total'),
            ];
            // Para el mapa en vivo del hero.
            $mapa = [
                'domisDisponibles' => \App\Models\User::role('domiciliario')->where('disponible', true)->count(),
                'pedidosEnCurso'   => \App\Models\Pedido::whereIn('estado', ['pendiente', 'confirmado', 'en_preparacion', 'en_camino'])->count(),
            ];
            $actividadReciente = \App\Models\Pedido::with(['cliente', 'restaurante'])
                ->latest()->limit(8)->get();

            // Pedidos de toda la plataforma en los últimos 7 días (gráfica).
            $porDia = \App\Models\Pedido::where('created_at', '>=', $hoy->copy()->subDays(6))
                ->selectRaw("DATE(created_at) as dia, COUNT(*) as pedidos,
                             SUM(CASE WHEN estado = 'entregado' THEN total ELSE 0 END) as ingresos")
                ->groupBy('dia')->get()->keyBy('dia');
            $diasEs = ['D', 'L', 'M', 'X', 'J', 'V', 'S'];
            $pedidosSemana = [];
            for ($i = 6; $i >= 0; $i--) {
                $d = $hoy->copy()->subDays($i);
                $pedidosSemana[] = [
                    'label'    => $diasEs[$d->dayOfWeek],
                    'fecha'    => $d->format('d/m'),
                    'esHoy'    => $i === 0,
                    'pedidos'  => (int) ($porDia[$d->toDateString()]->pedidos ?? 0),
                    'ingresos' => (float) ($porDia[$d->toDateString()]->ingresos ?? 0),
                ];
            }

            // Restaurantes con más pedidos entregados en los últimos 30 días.
            $topRestaurantes = \App\Models\Restaurante::withCount(['pedidos as entregados' => fn ($q) => $q
                    ->where('estado', 'entregado')
                    ->where('created_at', '>=', $hoy->copy()->subDays(30))])
                ->orderByDesc('entregados')
                ->limit(5)->get()
                ->filter(fn ($r) => $r->entregados > 0)->values();

            return view('admin.dashboard', compact('stats', 'mapa', 'actividadReciente', 'pedidosSemana', 'topRestaurantes'));
        })->name('dashboard');

        Route::get('/usuarios', [AdminUsuarioController::class, 'index'])->name('usuarios.index');
        Route::patch('/restaurantes/{restaurante}/toggle', [AdminUsuarioController::class, 'toggleRestaurante'])->name('restaurantes.toggle');
    });

    // Perfil (todos los roles)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
