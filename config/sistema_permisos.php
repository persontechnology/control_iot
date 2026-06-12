<?php
// config/sistema_permisos.php

/**
 * Catálogo centralizado de permisos del SISTEMA.
 *
 * Estructura: ['grupo_funcional' => ['entidad' => ['accion', 'accion', ...]]]
 * Cada permiso se genera con la convención `entidad.accion` (ej: usuarios.ver).
 *
 * Este archivo es la fuente única de verdad para el RolPermisoSeeder.
 * Agregar/quitar permisos aquí y re-ejecutar el seeder.
 */

return [

    // ===== Seguridad y acceso =====
    'seguridad' => [
        'usuarios'  => ['ver', 'crear', 'editar', 'eliminar'],
        'roles'     => ['ver', 'crear', 'editar', 'eliminar', 'asignar'],
        'perfiles'  => ['ver', 'editar'],
        'accesos'   => ['ver'],
        'auditoria' => ['ver'],
    ],

];