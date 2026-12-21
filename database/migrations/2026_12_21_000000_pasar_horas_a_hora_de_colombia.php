<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/*
 * Hasta el 2026-12-21 la app usaba la zona horaria UTC, así que todas las fechas se
 * guardaron 5 horas adelantadas respecto a Colombia. Desde ahora config/app.php usa
 * America/Bogota (UTC-5, sin horario de verano), y esta migración resta 5 horas a las
 * fechas ya guardadas para que todo quede en la misma hora.
 *
 * En una base de datos nueva (migrate:fresh) las tablas están vacías y no cambia nada.
 */
return new class extends Migration
{
    private array $columnas = [
        'users'                  => ['email_verified_at', 'created_at', 'updated_at'],
        'restaurantes'           => ['created_at', 'updated_at'],
        'productos'              => ['created_at', 'updated_at'],
        'pedidos'                => ['created_at', 'updated_at', 'recogiendo_at'],
        'pedido_items'           => ['created_at', 'updated_at'],
        'calificaciones'         => ['created_at', 'updated_at'],
        'notifications'          => ['created_at', 'updated_at', 'read_at'],
        'device_tokens'          => ['created_at', 'updated_at'],
        'personal_access_tokens' => ['created_at', 'updated_at', 'last_used_at', 'expires_at'],
        'password_reset_tokens'  => ['created_at'],
        'failed_jobs'            => ['failed_at'],
        'roles'                  => ['created_at', 'updated_at'],
        'permissions'            => ['created_at', 'updated_at'],
    ];

    public function up(): void
    {
        $this->mover('DATE_SUB');
    }

    public function down(): void
    {
        $this->mover('DATE_ADD');
    }

    private function mover(string $funcion): void
    {
        if (! in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            return;
        }

        foreach ($this->columnas as $tabla => $columnas) {
            if (! DB::getSchemaBuilder()->hasTable($tabla)) {
                continue;
            }
            $existentes = array_filter($columnas, fn ($c) => DB::getSchemaBuilder()->hasColumn($tabla, $c));
            if (! $existentes) {
                continue;
            }
            // Todas las columnas de la tabla en un solo UPDATE, para que ninguna se toque dos veces.
            $set = implode(', ', array_map(
                fn ($c) => "`{$c}` = {$funcion}(`{$c}`, INTERVAL 5 HOUR)",
                $existentes
            ));
            DB::statement("UPDATE `{$tabla}` SET {$set}");
        }
    }
};
