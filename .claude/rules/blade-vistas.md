# Reglas de vistas Blade

- Blade puro, sin frameworks JS (no Vue/React/Livewire). JS vanilla mínimo
  para interactividad puntual (fetch de polling, Chart.js, Leaflet).
- Estructura: `resources/views/<modulo>/{index,create,edit,show}.blade.php`
  + parciales en `resources/views/<modulo>/partials/`.
- Layout único `resources/views/layouts/app.blade.php` (basado en Breeze)
  con secciones: título, breadcrumbs, contenido. Menú lateral dinámico
  filtrado por permisos (`@can`).
- Componentes Blade reutilizables en `resources/views/components/`:
  tabla, paginación, badge de estado, badge de severidad, tarjeta de métrica,
  formulario de confirmación de borrado.
- Salida SIEMPRE escapada con `{{ }}` (ver regla de seguridad).
- Formularios: `@csrf`, `@method` cuando aplique, repoblado con `old()`,
  errores con `@error`. Validación siempre en Form Request, nunca en vista
  ni controlador.
- Textos de interfaz en español directamente (instalación mono-idioma);
  mensajes flash estandarizados: session('exito'), session('error').
- Fechas mostradas en zona horaria de la empresa (config) con formato
  `d/m/Y H:i`.
- Tablas con paginación de Laravel (`->paginate()`), filtros por GET
  preservados con `appends()`.
- Gráficas: Chart.js desde CDN en el layout; cada vista pasa datos como
  JSON con `@json($datos)`. Mapas: Leaflet + OpenStreetMap (sin API key).
- Accesibilidad mínima: labels en inputs, botones con texto (no solo íconos).
