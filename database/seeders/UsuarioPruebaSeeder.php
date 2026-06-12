<?php
// database/seeders/UsuarioPruebaSeeder.php

namespace Database\Seeders;

use App\Enums\RolSistema;
use App\Models\PerfilUsuario;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * Seeder de usuarios de prueba del SISTEMAS.
 *
 * Crea un usuario por cada rol del Enum RolSistema con su 
 * IMPORTANTE: las contraseñas de este seeder son únicamente para
 * desarrollo. NO debe ejecutarse en producción. La validación está
 * implementada en el método run().
 */
class UsuarioPruebaSeeder extends Seeder
{
    /**
     * Contraseña uniforme para todos los usuarios de prueba.
     * Cambiar por una segura antes del despliegue.
     *
     * @var string
     */
    private const CONTRASENA_DEV = 'password';

    /**
     * Crea los usuarios de prueba, sus perfiles y asigna roles.
     *
     * @return void
     */
    public function run(): void
    {
        // Salvaguarda: no ejecutar en producción. Comprobar varias fuentes
        // (app env, configuración y variable de entorno) para soportar overrides
        $isProduction = app()->environment('production')
            || config('app.env') === 'production'
            || env('APP_ENV') === 'production';

        if ($isProduction) {
            $this->command->error('UsuarioPruebaSeeder está bloqueado en producción.');
            return;
        }

        foreach ($this->datosUsuarios() as $datos) {
            DB::transaction(function () use ($datos) {
                $user = $this->crearOActualizarUsuario($datos);
                $user->syncRoles([$datos['rol']->value]);
            });
        }

        $this->mostrarResumen();
    }

    /**
     * Devuelve el dataset de usuarios a crear. Centralizado para mantenibilidad.
     *
     * Direcciones tomadas del listado de calles del Art. 16 de la Ordenanza.
     * Cédulas con dígito verificador correcto (algoritmo módulo 10),
     * mayoría con prefijo 05 (provincia de Cotopaxi).
     *
     * @return array<int, array<string, mixed>>
     */
    private function datosUsuarios(): array
    {
        return [
            [
                'rol'              => RolSistema::SuperAdmin,
                'name'             => 'Administrador SIMETSA',
                'email'            => 'admin@simetsa.gob.ec',
                'cedula'           => '1710034065',
                'telefono_celular' => '0998765432',
                'telefono'         => '032729001',
                'direccion'        => 'Av. Olmedo y Calle Bolívar',
                'fecha_nacimiento' => '1985-03-15',
                'genero'           => 'M',
            ],
            /* AÑADIR MÁS USUARIOS DE PRUEBA AQUÍ */
        ];
    }

    /**
     * Crea el User en `users` o lo actualiza si ya existe (búsqueda por email).
     *
     * @param  array<string, mixed>  $datos  Datos de la fila del dataset
     * @return \App\Models\User
     */
    private function crearOActualizarUsuario(array $datos): User
    {
        return User::updateOrCreate(
            ['email' => $datos['email']],
            [
                'name'              => $datos['name'],
                'password'          => Hash::make(self::CONTRASENA_DEV),
                'email_verified_at' => now(),
            ]
        );
    }



    /**
     * Muestra en consola un resumen tabular con las credenciales generadas.
     *
     * @return void
     */
    private function mostrarResumen(): void
    {
        $this->command->info('');
        $this->command->info('=== Usuarios de prueba creados ===');
        $this->command->table(
            ['Rol', 'Nombre', 'Email', 'Cédula', 'Contraseña'],
            array_map(
                fn (array $u) => [
                    $u['rol']->etiqueta(),
                    $u['name'],
                    $u['email'],
                    self::CONTRASENA_DEV,
                ],
                $this->datosUsuarios()
            )
        );
        $this->command->warn('Contraseñas SOLO para desarrollo. Rotar antes de producción.');
    }
}