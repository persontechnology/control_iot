# Entrega 1 — Estructura Claude Code para la Plataforma IoT

## Instalación
1. Copia TODO el contenido de este paquete en la raíz de tu proyecto Laravel
   (donde está `composer.json`), preservando las rutas:
   - `CLAUDE.md` (raíz)
   - `.claude/` (settings.json, rules/, commands/)
   - `docs/` (plan, arquitectura, flujo, estado, dispositivos/, modulos/)
2. Agrega a tu `.gitignore`:
   ```
   CLAUDE.local.md
   .claude/settings.local.json
   ```
3. Haz commit de todo lo demás (CLAUDE.md, .claude/ y docs/ SÍ se versionan).
4. Abre Claude Code en VS Code dentro del proyecto y verifica con `/memory`
   que el CLAUDE.md del proyecto esté cargado.

## Prerrequisito de infraestructura (antes de M02.4)
Instala el proxy oficial `chirpstack-rest-api` junto a tu ChirpStack
(paquete .deb o Docker; por defecto escucha en :8090 y apunta al gRPC :8080)
y genera un API key desde la consola de ChirpStack. Guarda en `.env`:
`CHIRPSTACK_API_URL`, `CHIRPSTACK_API_TOKEN`, `CHIRPSTACK_APPLICATION_ID`.

## Cómo trabajar (resumen)
Cada módulo/submódulo en un chat nuevo de Claude Code. Mensaje típico:
> Trabaja el submódulo 1.4 según docs/modulos/01-organizacion.md

Claude leerá `docs/estado.md`, implementará solo ese alcance, ejecutará las
pruebas y actualizará el estado. El comando `/crear-recurso NombreModelo`
genera CRUDs completos siguiendo todas las reglas.

## Qué sigue
Pedir la Entrega 2: `docs/modulos/01-organizacion.md` (especificación
detallada del módulo M01 con su esquema de BD) para empezar a desarrollar.
