# Reglas de pruebas (PHPUnit)

- Framework: **PHPUnit** (clases que extienden `Tests\TestCase`). NO usar Pest.
- Toda funcionalidad entrega sus pruebas en la misma sesión:
  - **Feature**: endpoints, flujos web, webhook, comandos artisan.
  - **Unit**: servicios, handlers de aplicaciones, cálculos (ej. % de llenado).
- Nombres en español descriptivos:
  `test_rechaza_evento_sin_token()`, `test_genera_alerta_por_pulsacion_larga()`.
- Usar `RefreshDatabase`, factories para TODOS los modelos (se crean junto
  con el modelo: bandera `-f`), y `Queue::fake()`, `Notification::fake()`,
  `Http::fake()` según corresponda. Las llamadas al proxy chirpstack-rest-api
  SIEMPRE se simulan con `Http::fake()`.
- Payloads de prueba: usar los ejemplos reales documentados en
  `docs/dispositivos/*.md` (no inventar estructuras).
- Pruebas críticas obligatorias del proyecto:
  1. Webhook de ingesta (token válido/inválido, persistencia, deduplicación,
     devEUI desconocido → bandeja).
  2. Job de procesamiento de eventos (actualización de estado del dispositivo).
  3. Cada handler de aplicación (genera/no genera alerta según configuración,
     apertura y cierre por trigger/deactivation).
  4. Sincronización con ChirpStack (éxito, fallo con reintento, estados).
  5. Autorización: usuarios sin permiso reciben 403 en cada recurso.
- Al terminar, indicar siempre el comando de ejecución:
  `php artisan test --filter=NombreDeLaPrueba` y ejecutar la suite del
  módulo antes de marcar el submódulo como completado en `docs/estado.md`.
- La base de pruebas usa PostgreSQL (no sqlite) para que jsonb se comporte
  igual que en producción; configurar en `phpunit.xml` una BD `*_test`.
