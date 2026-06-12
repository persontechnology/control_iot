# Flujo de trabajo por sesión

Cada módulo o submódulo se desarrolla en un **chat nuevo** de Claude Code.
Ninguna sesión asume contexto de conversaciones anteriores: el repositorio
(este archivo, `docs/estado.md` y las especificaciones) es la única memoria.

## Protocolo de cada sesión

1. **Leer `docs/estado.md`**: ver qué está hecho, en curso y las decisiones
   registradas. No re-implementar nada marcado como completado.
2. **Leer la especificación del módulo** indicada por el usuario en
   `docs/modulos/XX-nombre.md` y, si la tarea involucra dispositivos,
   el documento correspondiente en `docs/dispositivos/`.
3. **Confirmar el alcance** con una frase antes de codificar: qué submódulo
   se implementará y qué archivos se crearán/modificarán.
4. **Implementar SOLO el submódulo solicitado.** Si se detecta que algo de
   otro módulo es prerrequisito y no está hecho, avisar al usuario en lugar
   de implementarlo por cuenta propia.
5. **Entregar en el formato del CLAUDE.md raíz**: comandos artisan en una
   línea → código completo → explicación breve → pruebas.
6. **Ejecutar las pruebas** del submódulo (`php artisan test --filter=...`)
   y corregir hasta que pasen.
7. **Actualizar `docs/estado.md`**: marcar el submódulo, registrar decisiones
   tomadas y pendientes detectados.
8. **Proponer el commit** con mensaje en español:
   `M03.2: persistencia cruda de eventos ChirpStack`.

## Reglas del flujo

- Un submódulo por sesión como norma; dos solo si son triviales y contiguos.
- Si la especificación contradice el código existente, gana el código y se
  anota la discrepancia en `estado.md` como pendiente de revisión.
- Nunca modificar migraciones ya ejecutadas en otros submódulos: crear una
  migración nueva.
- Si falta información para decidir (ej. un umbral de negocio), preguntar al
  usuario; no inventar valores silenciosamente.
