# Ejecución real de go-live — roles, horarios y acta

Este documento complementa el checklist general y está orientado a ejecución operativa el día de salida.

## 0) Personalización rápida (completar antes del día de salida)

Rellena estos datos para dejar el runbook listo para ejecutar:

- Fecha de salida:
- Hora de inicio de ventana:
- Hora objetivo de apertura de tráfico:
- Entorno: producción / staging final

## Equipo asignado

- Líder técnico (Dev Lead):
- QA Lead:
- Aprobador de negocio:
- Soporte/Infra:

## Canales

- War room (chat):
- Canal de incidentes:
- Responsable de comunicación externa (si aplica):

## Agenda horaria exacta (rellenable)

- 21:00 – 21:15: checklist inicial y confirmación de responsables.
- 21:15 – 21:30: backup DB + backup media.
- 21:30 – 21:45: mantenimiento, deploy y migraciones.
- 21:45 – 22:00: cache de producción + importación final.
- 22:00 – 22:15: reconciliación estricta + smoke técnico.
- 22:15 – 22:30: smoke funcional negocio/QA.
- 22:30: decisión Go/No-Go y apertura de tráfico.

Puedes ajustar estos horarios manteniendo el mismo orden de tareas.

## 1) Roles y responsables

- **Líder técnico (Dev Lead)**: coordina despliegue, migraciones, importación y decisión técnica.
- **QA Lead**: ejecuta smoke/UAT final y valida criterios funcionales.
- **Responsable de negocio**: aprueba Go/No-Go por impacto comercial.
- **Soporte/Infra**: monitoreo, backups, DNS/reverse proxy y contingencias.

## 2) Agenda recomendada (ventana de 90 minutos)

## T-60 a T-45
- Dev Lead: confirma rama/tag release y variables de entorno.
- Soporte/Infra: backup DB + backup assets/media.
- QA Lead: prepara casos de smoke críticos.
- Negocio: confirma ventana y canales de comunicación.

## T-45 a T-30
- Dev Lead: activa mantenimiento si aplica.
- Dev Lead: despliega código del release.
- Dev Lead: ejecuta migraciones y cacheo de producción.

## T-30 a T-20
- Dev Lead: ejecuta importación final legacy.
- Dev Lead: ejecuta reconciliación estricta con reporte CSV.
- QA Lead: inicia verificación técnica rápida (headers + redirects).

## T-20 a T-10
- QA Lead: smoke funcional público/admin.
- Negocio: revisión visual y flujo de inquiry en muestra real.
- Soporte/Infra: monitoreo de errores y latencia.

## T-10 a T-0
- Dev Lead + QA Lead: consolidan checklist final.
- Negocio: decide Go/No-Go.
- Dev Lead: desactiva mantenimiento y habilita tráfico.

## 3) Matriz de decisión Go/No-Go

## Go (salir)
- Tests mínimos post-deploy: OK.
- Reconciliación `--strict`: OK.
- Smoke público/admin: OK.
- Redirecciones legacy prioritarias: OK.
- Sin errores críticos en logs en ventana de validación.

## No-Go (detener)
- Falla en importación/reconciliación estricta.
- Error crítico en inquiry o acceso admin.
- Caída de endpoints clave (`/`, `/rentals`, `/sitemap.xml`).
- Errores 5xx sostenidos en monitoreo post-release.

## 4) Comandos operativos (copy/paste)

```bash
php artisan down --retry=60
php artisan migrate --force
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan legacy:import-all --chunk=200
php artisan legacy:verify-import --strict --export --sample=20
php artisan test tests/Feature/SeoLegacyRedirectsTest.php tests/Feature/SecurityHeadersTest.php
php artisan up
```

## 5) Plantilla de acta de salida

## Datos base
- Fecha:
- Ventana de despliegue:
- Versión/tag:
- Responsable técnico:
- Responsable QA:
- Aprobador negocio:

## Resultado pre Go-Live
- Migraciones: OK / FAIL
- Importación final: OK / FAIL
- Reconciliación strict: OK / FAIL
- Smoke técnico: OK / FAIL
- Smoke funcional: OK / FAIL

## Decisión
- Estado: GO / NO-GO
- Hora de apertura de tráfico:
- Observaciones:

## Seguimiento 24h
- Incidentes detectados:
- Severidad:
- Acción aplicada:
- Estado final:

## 6) Plan de comunicación

- Canal principal: chat de war room (equipo técnico + negocio).
- Frecuencia durante ventana: actualización cada 10 minutos.
- Mensaje de cierre: confirmación de GO + resumen de validaciones.
- Si NO-GO: mensaje único con causa y ETA de reintento.

## 7) Versión prellenada sugerida

Si prefieres un formato listo para usar con horario de fin de semana:

- `CIERRE_GO_LIVE_EJECUCION_PRELLENADO.md`
