# Plataforma IoT — Laravel 11 + ChirpStack

Plataforma web IoT para gestionar dispositivos Milesight conectados por LoRaWAN.
ChirpStack es el servidor LoRaWAN (NO se modifica ni se toca su BD); Laravel es la
capa de negocio: ingesta de eventos, alertas, dashboards, reportes y operación.
Instalación mono-empresa (un cliente por instalación/dominio).

## Stack
- Laravel 11, PHP 8.3, Blade puro (sin frameworks JS), PostgreSQL
- Laravel Breeze (autenticación), Spatie Laravel Permission (roles/permisos en BD)
- Laravel Sanctum (solo API interna de los dashboards)
- Colas con driver `database`; payloads de eventos en columnas `jsonb`
- ChirpStack v4 + proxy `chirpstack-rest-api` (puerto 8090) para aprovisionamiento
- Pruebas con **PHPUnit** (no Pest)

## Flujo de trabajo por sesión (OBLIGATORIO)
Cada módulo/submódulo se desarrolla en un chat nuevo. El repositorio es la memoria.
@docs/flujo-trabajo.md

Al iniciar: leer `docs/estado.md` y la especificación del módulo en `docs/modulos/`.
Al terminar: actualizar `docs/estado.md`, ejecutar pruebas y proponer el commit.

## Idioma del código
- TODO en español: modelos, clases, variables, métodos, rutas, vistas, comentarios,
  mensajes y PHPDoc. Ej: `Dispositivo`, `Sucursal`, `Alerta`, `RegistrarEvento`.
- Excepción: convenciones del framework se mantienen (up, down, handle, index,
  store, boot, fillable, etc.).
- Si la pluralización de Laravel falla con una palabra en español, definir
  `protected $table` explícito en el modelo.

## Formato de respuesta al generar código
1. PRIMERO los comandos artisan, cada uno completo en UNA SOLA línea con todas
   sus banderas. Ej: `php artisan make:model Dispositivo -mcrsf --policy`
   Incluir TODOS los recursos (make:request, make:job, make:test, etc.).
2. Código completo de cada archivo (nunca placeholders tipo "// resto del código").
3. Explicación breve.
4. Pruebas PHPUnit + comando para ejecutarlas (`php artisan test --filter=...`).

## Reglas detalladas (leer la que aplique a la tarea)
- Seguridad: `.claude/rules/seguridad.md`
- Pruebas: `.claude/rules/pruebas.md`
- Base de datos y migraciones: `.claude/rules/base-de-datos.md`
- Vistas Blade: `.claude/rules/blade-vistas.md`

## Documentación de referencia
- Plan y mapa funcional: `docs/plan-desarrollo.md`
- Decisiones de arquitectura (LEER antes de decidir diseño): `docs/arquitectura.md`
- Estado/avance del proyecto: `docs/estado.md`
- Payloads y canales de dispositivos: `docs/dispositivos/` (ws101, at101,
  em400-mud, gs601) — usar estos payloads reales en pruebas y handlers.

## Principios arquitectónicos innegociables
1. Controladores delgados; lógica de negocio en `app/Servicios/` o Acciones;
   procesamiento pesado en Jobs en cola.
2. Validación SIEMPRE con Form Requests. Autorización con Policies + permisos
   Spatie (nunca comparar strings de rol sueltos).
3. NADA de tipos de dispositivo, aplicaciones, reglas, roles o permisos
   hardcodeados en enums/ifs: viven en catálogos de BD administrables por UI.
   La extensibilidad se logra con la columna `clase_handler` resuelta en runtime.
4. El webhook de ChirpStack responde rápido y delega a colas; el evento crudo
   se persiste SIEMPRE antes de procesar.
5. Eager loading (evitar N+1), transacciones en operaciones múltiples,
   casts tipados en modelos, `$fillable` explícito.
