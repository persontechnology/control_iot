Crea el recurso CRUD completo para el modelo: $ARGUMENTS

Sigue estrictamente el CLAUDE.md raíz y las reglas de `.claude/rules/`.
Antes de empezar, lee `docs/estado.md` y la especificación del módulo al que
pertenece el recurso, y confirma en una frase el alcance.

Entrega en este orden:

1. Comandos artisan consolidados, cada uno completo en UNA sola línea,
   empezando por:
   `php artisan make:model $ARGUMENTS -mcrsf --policy`
   y agregando en líneas individuales completas todos los recursos
   adicionales necesarios (Form Requests de store/update, pruebas Feature
   con `php artisan make:test`, y cualquier Job/Notification que aplique).

2. Código completo de cada archivo en español (migración con índices y
   jsonb donde aplique, modelo con $fillable y casts, Form Requests con
   reglas y mensajes en español, Policy registrada con permisos Spatie,
   controlador delgado, vistas Blade index/create/edit/show con el layout
   y componentes existentes, factory y seeder si corresponde).

3. Registro de rutas en `routes/web.php` con middleware de permisos,
   entrada del menú según permisos, y permisos Spatie nuevos agregados
   al seeder de arranque.

4. Pruebas PHPUnit (Feature de CRUD + autorización 403) y el comando
   `php artisan test --filter=...`. Ejecuta las pruebas y corrige hasta
   que pasen.

5. Actualiza `docs/estado.md` y propone el mensaje de commit.
