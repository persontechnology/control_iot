# Plan de desarrollo — mapa funcional congelado

MVP = M01 → M05. Post-MVP = M06 → M08. Cada módulo tiene su especificación
detallada en `docs/modulos/XX-nombre.md` (se genera antes de iniciarlo).
El avance real se registra en `docs/estado.md`.

## M01 — Organización y accesos (Fase 1)
1.1 Autenticación: Breeze ya instalado; ajustes de perfil y textos en español.
1.2 Usuarios: CRUD, activar/desactivar, asignación de roles y de sucursales
    (el usuario solo ve datos de sus ubicaciones).
1.3 Roles y permisos por UI: administración completa de Spatie desde
    pantallas; seeders solo como arranque inicial.
1.4 Ubicaciones jerárquicas: tabla única `ubicaciones` con `padre_id` y
    `tipo` (sucursal, zona, bodega, área); CRUD + vista de árbol.
1.5 Base de UI: layout Blade, menú dinámico según permisos, breadcrumbs,
    mensajes flash.
1.6 Auditoría: activity log en BD de modelos críticos y acciones de negocio,
    con pantalla de consulta filtrable (usuario, fecha, entidad).

## M02 — Catálogo e inventario de dispositivos (Fase 1)
2.1 Tipos de dispositivo: catálogo BD/UI (modelo, fabricante, métricas que
    reporta, intervalo esperado, device_profile_id de ChirpStack).
2.2 Dispositivos: CRUD con devEUI único, tipo, ubicación, estado operativo,
    notas.
2.3 Bandeja de no registrados: devEUI que envían eventos sin existir →
    pantalla de adopción en un clic.
2.4 Aprovisionamiento ChirpStack: ServicioChirpStack contra el proxy REST;
    alta/edición/baja espejo con claves OTAA, estado de sincronización
    visible, importación de dispositivos existentes, selector de device
    profiles leído de la API.

## M03 — Ingesta de eventos (Fase 2)
3.1 Webhook: endpoint POST, middleware de token secreto, rate limiting.
3.2 Persistencia cruda: tabla jsonb, deduplicación, todos los tipos de evento.
3.3 Procesamiento en cola: Job correlaciona devEUI y extrae `object`.
3.4 Estado de dispositivo: last_seen, batería, señal (RSSI/SNR), últimas
    métricas; detección de offline por intervalo esperado.
3.5 Monitor de ingesta: eventos crudos, errores de procesamiento, reproceso.

## M04 — Aplicaciones y alertas (Fase 3)
4.1 Tipos de aplicación: catálogo BD/UI con `clase_handler` y esquema de
    configuración.
4.2 Aplicaciones de dispositivo: asignar uso + formulario de configuración
    (JSON en BD).
4.3 Handlers del MVP (interfaz ManejadorAplicacion):
    - BotonEmergencia (WS101): pulsación corta/larga/doble → alerta según
      mapeo configurado.
    - RastreoGeocerca (AT101): posición, salida de geocerca, tamper, tilt.
    - NivelLlenado (EM400-MUD): distancia → % de llenado según altura de
      instalación; alertas por umbral.
    - DeteccionVapeo (GS601): vaping_index_alarm trigger/deactivation →
      apertura/cierre de alerta; interferencia.
    - UmbralGenerico: métrica + operador + valor, configurable por UI,
      reutilizable para dispositivos futuros.
4.4 Alertas: ciclo nueva → reconocida → resuelta, severidades, trazabilidad
    al evento origen, comentarios del operador. Auditadas (1.6).

## M05 — Dashboards (Fase 4 — cierre del MVP)
5.1 Dashboard general: online/offline, alertas activas, baterías bajas.
5.2 Detalle de dispositivo: estado, histórico paginado, gráficas Chart.js.
5.3 Vistas por aplicación: mapa Leaflet (AT101), niveles de llenado por
    ubicación (EM400), panel de vapeo/ambiental (GS601), panel de botones
    (WS101).
5.4 Endpoints JSON internos (Sanctum) + refresco por polling.

## M06 — Notificaciones (Fase 5)
6.1 Canales: in-app (database notifications) + correo.
6.2 Suscripciones por BD/UI: destinatarios por severidad, ubicación y tipo
    de aplicación.

## M07 — ChirpStack activo y tiempo real (Fase 6)
7.1 Acciones operativas vía API: downlinks (ej. silenciar buzzer GS601 con
    comando 5f, cambiar intervalo de reporte), consultas en vivo.
7.2 Laravel Reverb + Echo para alertas en tiempo real.

## M08 — Reportes y mantenimiento (Fase 7)
8.1 Reportes exportables (CSV/Excel): eventos, alertas, disponibilidad por
    ubicación y rango de fechas.
8.2 Retención: comando programado de agregación diaria + poda de crudos.
8.3 Salud del sistema: estado del worker, último evento recibido, healthcheck.

## Aplicaciones post-MVP (solo catálogo + handler; la base ya existe)
WS101: alarmas, asistencia, escenas, confirmación de tareas, check-in.
AT101: antirrobo, control de movimiento, historial avanzado, alarmas de
temperatura/inclinación.
EM400-MUD: ocupación de parqueos, nivel genérico.
GS601: humo/incendio, TVOC, PM, ambientales, vandalismo, ocupación.
