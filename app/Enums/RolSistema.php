<?php
// app/Enums/RolSistema.php

namespace App\Enums;

/**
 * Enum con los 6 roles autorizados del SISTEMA.
 *
 * - SuperAdmin:         Administrador técnico del sistema (uso interno).
 */
enum RolSistema: string
{
    case SuperAdmin        = 'super_admin';
    /* AÑADIR MAS */

    /**
     * Devuelve la etiqueta legible del rol para interfaces de usuario.
     *
     * @return string  Nombre del rol en español formal
     */
    public function etiqueta(): string
    {
        return match ($this) {
            self::SuperAdmin        => 'Super Administrador',
            /* AÑADIR MAS */
        };
    }

    /**
     * Devuelve todos los roles como array [valor => etiqueta].
     * Útil para llenar selects en formularios Blade.
     *
     * @return array<string, string>
     */
    public static function listado(): array
    {
        $listado = [];
        foreach (self::cases() as $rol) {
            $listado[$rol->value] = $rol->etiqueta();
        }
        return $listado;
    }
}