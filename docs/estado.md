# Estado del proyecto

> Este archivo es la memoria entre sesiones. Toda sesión lo lee al inicio
> y lo actualiza al final. Formato de marca: `[ ]` pendiente, `[~]` en curso,
> `[x]` completado.

**Última actualización:** (inicial — ningún módulo iniciado)
**Fase actual:** Preparación / M01

## Decisiones registradas
- Pruebas con PHPUnit (no Pest).
- MVP = M01 a M05 con UNA aplicación estrella por dispositivo:
  WS101 → botón de emergencia · AT101 → rastreo + geocerca ·
  EM400-MUD → nivel de llenado de basura · GS601 → detección de vapeo.
- Decodificación delegada a ChirpStack (codecs Milesight en device profiles);
  Laravel consume el campo `object` y guarda el `data` crudo como respaldo.
- Catálogos (tipos de dispositivo, tipos de aplicación, reglas, roles,
  permisos) viven en BD y se administran por UI; nada hardcodeado.
- Aprovisionamiento de dispositivos desde Laravel vía proxy chirpstack-rest-api.
- Auditoría con registro de actividad en BD (submódulo 1.6).
- Colas con driver database; tiempo real por polling en MVP (Reverb en M07).

## M01 — Organización y accesos
- [ ] 1.1 Ajustes de autenticación Breeze (perfil, textos en español)
- [ ] 1.2 Gestión de usuarios (CRUD, activar/desactivar, roles, sucursales)
- [ ] 1.3 Roles y permisos por UI (Spatie, seeders solo de arranque)
- [ ] 1.4 Ubicaciones jerárquicas (sucursal/zona/bodega/área, tabla única)
- [ ] 1.5 Base de UI (layout Blade, menú por permisos, flash, breadcrumbs)
- [ ] 1.6 Auditoría (registro de actividad en BD + pantalla de consulta)

## M02 — Catálogo e inventario de dispositivos
- [ ] 2.1 Tipos de dispositivo (catálogo BD/UI con device_profile_id)
- [ ] 2.2 Dispositivos (CRUD, devEUI único, ubicación, estado)
- [ ] 2.3 Bandeja de no registrados (adopción de devEUI desconocidos)
- [ ] 2.4 Aprovisionamiento ChirpStack (ServicioChirpStack: crear/editar/
      eliminar + claves OTAA + importar existentes + estado_sincronizacion)

## M03 — Ingesta de eventos
- [ ] 3.1 Webhook ChirpStack (middleware token secreto + rate limiting)
- [ ] 3.2 Persistencia cruda (jsonb, deduplicationId, todos los tipos de evento)
- [ ] 3.3 Procesamiento en cola (correlación devEUI, extracción de object)
- [ ] 3.4 Estado de dispositivo (last_seen, batería, señal, métricas, offline)
- [ ] 3.5 Monitor de ingesta (eventos crudos, errores, reproceso)

## M04 — Aplicaciones y alertas
- [ ] 4.1 Tipos de aplicación (catálogo BD/UI + clase_handler)
- [ ] 4.2 Aplicaciones de dispositivo (instancia + configuración JSON por UI)
- [ ] 4.3 Handlers MVP: BotonEmergencia (WS101), RastreoGeocerca (AT101),
      NivelLlenado (EM400-MUD), DeteccionVapeo (GS601) + UmbralGenerico
- [ ] 4.4 Alertas (ciclo nueva→reconocida→resuelta, severidades, comentarios)

## M05 — Dashboards (cierre del MVP)
- [ ] 5.1 Dashboard general (online/offline, alertas activas, baterías)
- [ ] 5.2 Detalle de dispositivo (estado, histórico, gráficas Chart.js)
- [ ] 5.3 Vistas por aplicación (mapa Leaflet AT101, niveles, panel vapeo)
- [ ] 5.4 Endpoints JSON internos (Sanctum) + polling

## M06 — Notificaciones (post-MVP)
- [ ] 6.1 Canales in-app (database) + correo
- [ ] 6.2 Suscripciones por BD/UI (severidad, ubicación, tipo de aplicación)

## M07 — ChirpStack activo y tiempo real (post-MVP)
- [ ] 7.1 Acciones operativas vía API (downlinks: silenciar buzzer GS601, etc.)
- [ ] 7.2 Laravel Reverb + Echo (reemplazo del polling)

## M08 — Reportes y mantenimiento (post-MVP)
- [ ] 8.1 Reportes exportables (CSV/Excel)
- [ ] 8.2 Retención (agregación diaria + poda de eventos crudos)
- [ ] 8.3 Salud del sistema (worker de colas, último evento, healthcheck)

## Backlog de aplicaciones post-MVP (se agregan por catálogo + handler)
- WS101: alarmas, asistencia, control de escenas, confirmación de tareas,
  check-in operativo.
- AT101: antirrobo, control de movimiento, historial de ubicación avanzado,
  alarma de temperatura/inclinación/tamper.
- EM400-MUD: ocupación de parqueos, medición de nivel genérica.
- GS601: humo/incendio (burning alarm), TVOC, PM, alertas ambientales,
  vandalismo (tamper), ocupación.

## Pendientes / notas entre sesiones
- (vacío)
