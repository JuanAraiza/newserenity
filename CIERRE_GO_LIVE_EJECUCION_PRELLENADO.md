# Go-live prellenado — Serenity Rentals

Documento listo para ejecutar en una ventana sugerida de bajo tráfico (fin de semana por la noche).

## Datos de salida (sugeridos)

- Fecha de salida: sábado 14 de marzo de 2026 (ficticia)
- Hora de inicio de ventana: 23:00
- Hora objetivo de apertura de tráfico: 00:30
- Entorno: producción

## Equipo asignado (ficticio, editable)

- Administrador: Adriana Vega
- Lider: Luis Romero
- Aprovacion: Valeria Soto
- Soporte: Marco Díaz

## Canales

- War room (chat): #war-room-go-live
- Canal de incidentes: #incidentes-produccion
- Responsable de comunicación externa (si aplica): Valeria Soto

## Timeline operativo (prellenado)

## 23:00 – 23:15
- Confirmación de equipo completo en war room.
- Verificación de acceso a producción y credenciales.
- Confirmación de versión/tag a desplegar.

## 23:15 – 23:30
- Backup de base de datos productiva.
- Backup de assets/media.
- Confirmación de backups válidos por Soporte/Infra.

## 23:30 – 23:45
- Activar mantenimiento:

```bash
php artisan down --retry=60
```

- Deploy de código release.
- Ejecutar migraciones:

```bash
php artisan migrate --force
```

## 23:45 – 00:00
- Regenerar cachés:

```bash
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

- Ejecutar importación final:

```bash
php artisan legacy:import-all --chunk=200
```

## 00:00 – 00:15
- Reconciliación estricta + evidencia CSV:

```bash
php artisan legacy:verify-import --strict --export --sample=20
```

- Smoke técnico:

```bash
php artisan test tests/Feature/SeoLegacyRedirectsTest.php tests/Feature/SecurityHeadersTest.php
```

## 00:15 – 00:30
- Smoke funcional rápido (QA + negocio):
  - `/`
  - `/rentals`
  - `/rentals/{slug}`
  - `/sitemap.xml`
  - `/robots.txt`
  - `/admin`
  - envío de inquiry de prueba

- Decisión Go/No-Go.

## 00:30
- Si GO, desactivar mantenimiento:

```bash
php artisan up
```

- Publicar mensaje interno “GO completado”.

## Matriz rápida de decisión

## GO
- `legacy:verify-import --strict` sin errores.
- Smoke técnico y funcional OK.
- Sin errores críticos en logs.

## NO-GO
- Error crítico en inquiry/admin.
- Fallo de integridad en import/reconciliación.
- Errores 5xx sostenidos en rutas críticas.

## Rollback express (si NO-GO)

1. Activar mantenimiento:

```bash
php artisan down --retry=60
```

2. Restaurar release anterior.
3. Restaurar base y media desde backup.
4. Limpiar caché y revalidar smoke mínimo.
5. Abrir tráfico con versión anterior estable.

## Acta rápida (completar)

- Fecha:
- Release/tag:
- Estado final: GO / NO-GO
- Hora de apertura de tráfico:
- Incidentes:
- Responsable de cierre:
