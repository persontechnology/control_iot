<?php
// database/seeders/RolPermisoSeeder.php

namespace Database\Seeders;

use App\Enums\RolSistema;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

/**
 * Seeder que crea los roles y permisos del SISTEMA
 *
 * Distribución de responsabilidades por rol:
 * - super_admin:        todos los permisos.
 */
class RolPermisoSeeder extends Seeder
{
    /**
     * Punto de entrada del seeder. Coordina el orden de creación:
     *   1) limpiar caché de Spatie
     *   2) crear permisos del catálogo
     *   3) crear los 6 roles
     *   4) asignar permisos a cada rol
     *
     * @return void
     */
    public function run(): void
    {
        // Limpia la caché de Spatie para evitar conflictos en re-ejecuciones.
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $this->crearPermisos();
        $this->crearRoles();
        // Limpiar caché de nuevo: crearPermisos() insertó nuevos registros y
        // Spatie puede haber re-cacheado el conjunto previo durante el proceso.
        app()[PermissionRegistrar::class]->forgetCachedPermissions();
        $this->asignarPermisos();
    }

    /**
     * Crea (o reutiliza si ya existen) todos los permisos definidos en
     * el catálogo config/sistema_permisos.php.
     *
     * @return void
     */
    private function crearPermisos(): void
    {
        // El catálogo está agrupado por módulo → entidad → acciones.
        $catalogo = config('sistema_permisos');

        foreach ($catalogo as $modulo) {
            foreach ($modulo as $entidad => $acciones) {
                foreach ($acciones as $accion) {
                    // firstOrCreate evita duplicados al re-ejecutar el seeder.
                    Permission::firstOrCreate([
                        'name'       => "{$entidad}.{$accion}",
                        'guard_name' => 'web',
                    ]);
                }
            }
        }
    }

    /**
     * Crea (o reutiliza si ya existen) los 6 roles del sistema.
     * Los nombres provienen del Enum RolSistema (fuente única de verdad).
     *
     * @return void
     */
    private function crearRoles(): void
    {
        foreach (RolSistema::cases() as $rol) {
            Role::firstOrCreate([
                'name'       => $rol->value,
                'guard_name' => 'web',
            ]);
        }
    }

    /**
     * Asigna a cada rol los permisos correspondientes a sus
     * responsabilidades según la Ordenanza SIMETSA.
     *
     * Se usa syncPermissions() para que la re-ejecución del seeder
     * deje el estado limpio (idempotente).
     *
     * @return void
     */
    private function asignarPermisos(): void
    {
        // Super Admin: acceso total
        Role::findByName(RolSistema::SuperAdmin->value)
            ->syncPermissions(Permission::all());


        // Añadir mas ejemplo
        /* Role::findByName(RolSistema::Conductor->value)
            ->syncPermissions($this->permisosConductor()); */
    }

    /**
     * Ejemplo de método para obtener permisos específicos para un rol.
     * En este caso, el rol Conductor solo tiene acceso a ver su perfil.
     */
    /* private function permisosConductor():array
    {
        return [
            // Autogestión
            'perfiles.ver', 'perfiles.editar',
            // Otros permisos específicos para el Conductor...
        ];
    } */



}