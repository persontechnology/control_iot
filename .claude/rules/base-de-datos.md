# Reglas de base de datos (PostgreSQL)

- Nombres de tablas y columnas en español, snake_case, plural para tablas:
  `dispositivos`, `tipos_dispositivo`, `aplicaciones_dispositivo`, `alertas`,
  `eventos_dispositivo`, `ubicaciones`. Si la pluralización automática de
  Laravel falla, definir `protected $table` en el modelo.
- Claves foráneas con `foreignId()->constrained()` indicando tabla explícita
  cuando el nombre no sea inferible. Borrado: `restrictOnDelete()` por defecto;
  `cascadeOnDelete()` solo justificado (ej. detalles de un padre).
- Payloads y configuraciones flexibles: `jsonb()` (nunca `json()` ni text).
- Índices obligatorios en columnas de búsqueda/correlación:
  `dev_eui`, `tipo_evento`, `recibido_en`, `estado`, combinados cuando el
  patrón de consulta lo pida (ej. `[dispositivo_id, recibido_en]`).
- Timestamps de eventos del mundo real con `timestampTz` (zona horaria).
- Catálogos administrables por UI: incluir `activo` (boolean) y `orden`
  cuando aplique; NUNCA resolver catálogos con enums PHP hardcodeados.
  Enums PHP solo para estados internos de ciclo de vida
  (ej. EstadoAlerta: nueva/reconocida/resuelta) con backed enum + cast.
- Modelos: `$fillable` explícito, `casts()` tipados (datetime, boolean,
  array/AsArrayObject para jsonb, enums), relaciones con tipos de retorno.
- Transacciones (`DB::transaction`) en toda operación que toque más de una
  tabla (ej. crear dispositivo + despachar sincronización + auditar).
- Prohibido editar una migración ya ejecutada/commiteada: crear una nueva.
- Seeders: solo datos de arranque (roles base, permisos, tipos iniciales de
  dispositivo/aplicación). La fuente de verdad posterior es la UI/BD.
- Consultas con eager loading (`with`) en listados; vigilar N+1.
