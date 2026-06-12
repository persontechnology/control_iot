# Reglas de seguridad

- Secretos SOLO en `.env`, accedidos vía `config()` (nunca `env()` fuera de
  archivos de config, nunca valores en el código ni en migraciones/seeders).
- `$fillable` explícito en todos los modelos (prohibido `$guarded = []`).
- Webhook ChirpStack: middleware propio `VerificarTokenChirpStack` que compara
  con `hash_equals()` el token del header contra `config('servicios.chirpstack.token_webhook')`.
  No usar Sanctum en ese endpoint. Aplicar rate limiting (`throttle`).
- API interna de dashboards: Sanctum + middleware de permisos Spatie.
- Autorización: Policies registradas + permisos Spatie en cada acción de
  controlador (`authorize()`) y en vistas (`@can`). Prohibido
  `auth()->user()->hasRole('admin')` disperso; los permisos definen el acceso.
- Blade: salida siempre con `{{ }}`. `{!! !!}` prohibido con cualquier dato
  que provenga de usuarios o de payloads de dispositivos.
- Validar y sanear TODO dato externo, incluidos los payloads de ChirpStack:
  el campo `object` se valida contra lo esperado por el tipo de dispositivo
  antes de usarse; valores fuera de rango se registran como anomalía.
- Subidas de archivos (si las hay): validar mime y tamaño, almacenar fuera
  de public con nombres generados.
- Consultas: solo Eloquent/Query Builder con bindings; prohibido interpolar
  variables en SQL crudo. Si se usa `whereRaw`, con bindings.
- Sesiones/CSRF: formularios siempre con `@csrf`; rutas de mutación nunca GET.
- No exponer IDs internos donde baste el devEUI o un UUID; las rutas de
  recursos sensibles validan pertenencia a las ubicaciones del usuario.
- Logs: nunca registrar tokens, claves OTAA ni contraseñas.
