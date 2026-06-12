# EM400-MUD — Sensor ultrasónico de distancia multifuncional

LoRaWAN Clase A, rango 3–450 cm, IP67, baterías 2×9000 mAh (≈10 años).
Modos de trabajo del dispositivo: `standard`, `bin` (basurero), `parking`.
Aplicación estrella MVP: **nivel de llenado de basura**. Backlog: ocupación
de parqueos, medición de nivel genérica.

## Campos del `object` decodificado
| Campo | Tipo | Notas |
|---|---|---|
| `distance` | int | Distancia en **mm** (uint16) |
| `distance_alarm` | string | `threshold_alarm` / `threshold_alarm_release` (solo en paquete de alarma) |
| `temperature` | float | °C (int16/10) |
| `temperature_alarm` | string | `threshold_alarm` / `threshold_alarm_release` |
| `position` | string | `normal`, `tilt` |
| `battery` | int | 0–100 % |

## Estructura cruda (referencia)
| Canal/Tipo | Significado |
|---|---|
| `01 75` | Batería % |
| `03 67` | Temperatura |
| `04 82` | Distancia (mm) |
| `05 00` | Posición normal/tilt |
| `83 67` | Temperatura + alarma (byte extra: 0 release, 1 alarm) |
| `84 82` | Distancia + alarma (byte extra: 0 release, 1 alarm) |

## Cálculo de % de llenado (lo hace Laravel, no el dispositivo)
```
porcentaje = clamp(((altura_instalacion_mm - distance) / altura_util_mm) * 100, 0, 100)
```
- `altura_instalacion_mm`: distancia del sensor al fondo del contenedor vacío.
- `altura_util_mm`: por defecto igual a `altura_instalacion_mm`; configurable
  si el contenedor tiene zona muerta.
- `position = tilt` invalida la lectura de nivel (contenedor volcado o tapa
  abierta): no calcular %, generar alerta si está configurada.

## Configuración esperada de la aplicación "Nivel de llenado" (JSON)
```json
{
  "altura_instalacion_mm": 1200,
  "umbral_alerta_pct": 80,
  "umbral_critico_pct": 95,
  "severidad_alerta": "media",
  "severidad_critica": "alta",
  "alerta_inclinacion": {"habilitada": true, "severidad": "media"}
}
```

## Reglas del handler NivelLlenado
- Cada `distance` → calcular % y guardarlo como métrica del dispositivo.
- Cruce ascendente de `umbral_alerta_pct` → alerta; de `umbral_critico_pct`
  → elevar severidad. Al bajar del umbral (vaciado) → cerrar la alerta.
- Si llega `distance_alarm` del propio dispositivo, tratarlo como refuerzo:
  abrir con `threshold_alarm`, cerrar con `threshold_alarm_release`
  (sin duplicar si la alerta por % ya existe).
- Lecturas fuera de rango físico (<30 mm o >4500 mm) → registrar anomalía,
  no calcular %.
