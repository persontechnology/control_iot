# Arquitectura — decisiones congeladas

Estas decisiones ya fueron tomadas. Ninguna sesión debe contradecirlas sin
autorización explícita del usuario (y si se cambian, se actualiza este archivo).

## 1. Roles de cada sistema
- **ChirpStack v4**: servidor LoRaWAN, device profiles, codecs de decodificación.
  No se modifica su código ni su base de datos.
- **Laravel**: negocio, alertas, dashboards, reportes, administración.
- Comunicación ChirpStack → Laravel: HTTP Integration (webhook POST).
- Comunicación Laravel → ChirpStack: proxy oficial `chirpstack-rest-api`
  (REST sobre la API gRPC, puerto 8090, auth con header
  `Grpc-Metadata-Authorization: Bearer <token>`). Config en `.env`:
  `CHIRPSTACK_API_URL`, `CHIRPSTACK_API_TOKEN`, `CHIRPSTACK_APPLICATION_ID`.

## 2. Decodificación
Los codecs JS de Milesight viven en los device profiles de ChirpStack.
Laravel consume el campo `object` (ya decodificado) del evento y guarda
siempre el `data` (base64 crudo) como respaldo. NO se reimplementa la
decodificación en PHP. Nota WS101: el `msgid` del button_event lo genera el
codec aleatoriamente → NUNCA usarlo para idempotencia; usar `deduplicationId`.

## 3. Ingesta
- Endpoint `POST /api/chirpstack/eventos?event=<tipo>` protegido por middleware
  propio de token secreto en header (NO Sanctum) + rate limiting.
- El controlador solo valida y persiste el evento crudo (tabla con `jsonb`),
  responde 200 y despacha un Job. Todo el procesamiento es en cola
  (driver `database`, worker supervisado).
- Se guardan TODOS los tipos de evento: up, join, status, ack, log/error.
- Deduplicación por `deduplicationId`.
- devEUI desconocido → registro en bandeja de no registrados (no se descarta).

## 4. Extensibilidad de dispositivos (clave del producto)
- `tipos_dispositivo`, `tipos_aplicacion`, `aplicaciones_dispositivo`,
  reglas, roles y permisos: **catálogos en BD administrados por UI**.
  Prohibido hardcodear modelos de dispositivo en enums o condicionales.
- `tipos_aplicacion.clase_handler` guarda el FQCN del handler; un resolutor
  lo instancia en runtime. Contrato común:
  `interface ManejadorAplicacion { public function manejar(EventoDecodificado $evento, AplicacionDispositivo $aplicacion): void; }`
- Incorporar un dispositivo nuevo = 1 registro en catálogo (UI) + decoder en
  ChirpStack + (solo si trae lógica nueva) 1 clase handler. Debe existir un
  `ManejadorUmbralGenerico` configurable por UI para cubrir casos simples
  sin escribir código.
- La configuración de cada aplicación (umbrales, mapeo de pulsaciones,
  severidades, destinatarios) es JSON en BD editable por formulario.

## 5. Aprovisionamiento de dispositivos
Laravel es el punto único de administración. Alta en UI → registro local con
`estado_sincronizacion = pendiente` → Job llama al proxy REST
(`POST /api/devices` + `POST /api/devices/{devEui}/keys`) → `sincronizado` o
`error` (con reintentos y detalle visible). Importación de dispositivos
existentes desde ChirpStack hacia la bandeja de adopción.
Laravel = fuente de verdad del negocio; ChirpStack = fuente de verdad LoRaWAN.

## 6. Datos y retención
- PostgreSQL. Payloads en `jsonb` con índices en (dev_eui, tipo_evento,
  recibido_en). Métricas frecuentes también en columnas propias.
- Post-MVP: agregación diaria + poda programada de eventos crudos antiguos.
  El particionado queda como optimización futura (no necesario con pocos
  dispositivos).

## 7. Frontend
- Blade puro + Chart.js (gráficas) + Leaflet/OpenStreetMap (mapas).
- Tiempo real en MVP: polling (fetch cada 15-30 s a endpoints JSON con
  Sanctum). Laravel Reverb + Echo se incorpora en M07 sin rediseñar vistas.

## 8. Seguridad y auditoría
- Ver `.claude/rules/seguridad.md`.
- Auditoría: registro de actividad en BD (paquete spatie/laravel-activitylog)
  sobre modelos críticos + eventos de negocio (reconocer alerta, cambiar
  umbral, sincronizar dispositivo), con pantalla de consulta filtrable.

## 9. Estructura de carpetas propia
- `app/Servicios/` — servicios de negocio (ServicioChirpStack, etc.)
- `app/Servicios/Manejadores/` — handlers de aplicaciones
- `app/Jobs/` — procesamiento en cola
- `app/Http/Middleware/VerificarTokenChirpStack.php`
- `docs/` — fuente de verdad del proyecto (este directorio)
