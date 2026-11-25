# Cierre de proyecto — UAT, go-live y rollback

Este documento define el cierre operativo para publicar la nueva app Laravel de Serenity Rentals con riesgo controlado.

## 1) Criterio de “listo para salir” (Go/No-Go)

La salida a producción solo se aprueba si se cumple TODO:

- Suite de tests en verde.
- Importación legacy final ejecutada sin errores.
- Reconciliación sin diferencias críticas (`legacy:verify-import --strict` aprobado).
- Redirecciones legacy (301) verificadas en muestra representativa.
- Headers de seguridad activos y verificados.
- UAT de negocio firmado (catálogo, disponibilidad, inquiry, admin comercial).
- Backups de base + assets tomados antes del corte.

## 2) Checklist UAT funcional (previo al corte)

### Público
- Home carga y navegación principal funciona.
- Listado de propiedades: filtros por ubicación/amenidad/ocupación/precio/fechas.
- Detalle de propiedad: galería, tarifas, disponibilidad, amenities.
- Formulario de inquiry: alta correcta y mensaje de confirmación.
- Sitemap y robots accesibles (`/sitemap.xml`, `/robots.txt`).

### Admin (Filament)
- CRUD de propiedades, amenities, ubicaciones.
- Gestión de imágenes: portada única, orden, reordenamiento.
- Estados comerciales inquiry: `new`, `contacted`, `closed`.
- Historial de estado visible y correcto.
- Exportaciones CSV (filtros, seleccionados y resumen comercial).

### SEO
- Metadatos OG/Twitter y canonical en páginas clave.
- JSON-LD presente en listado/detalle.
- Redirecciones legacy más críticas con HTTP 301.

## 3) Runbook de cutover (día de salida)

## T-60 min
- Confirmar ventana de despliegue y responsables conectados.
- Respaldar base de datos productiva.
- Respaldar carpeta de media pública.
- Verificar `.env` productivo y conexión de base.

## T-30 min
- Activar modo mantenimiento (si aplica a estrategia):

```bash
php artisan down --retry=60
```

- Desplegar código y dependencias.
- Ejecutar migraciones:

```bash
php artisan migrate --force
```

- Regenerar caches:

```bash
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## T-20 min
- Ejecutar importación final legacy:

```bash
php artisan legacy:import-all --chunk=200
```

- Validar reconciliación estricta + reporte:

```bash
php artisan legacy:verify-import --strict --export --sample=20
```

## T-10 min
- Smoke test técnico:

```bash
php artisan test tests/Feature/SeoLegacyRedirectsTest.php tests/Feature/SecurityHeadersTest.php
```

- Verificar manualmente rutas críticas:
  - `/`
  - `/rentals`
  - `/rentals/{slug}` (muestra)
  - `/sitemap.xml`
  - `/robots.txt`
  - `/admin`

## T-0 min
- Salir de mantenimiento:

```bash
php artisan up
```

- Confirmar monitoreo de logs y errores activos.

## 4) Verificación post-release (primeras 24h)

- Revisar errores en logs cada 30-60 minutos primeras 4h.
- Revisar envíos de inquiries y estado comercial.
- Validar redirecciones 301 más consultadas.
- Revisar tiempos de respuesta de páginas clave.
- Confirmar indexación inicial en Search Console (sitemap enviado).

## 5) Plan de rollback

Rollback se activa si ocurre cualquiera de estos eventos:

- Caída prolongada (>10 min) en páginas críticas.
- Errores funcionales críticos en flujo de inquiry/admin.
- Fallo de integridad de datos en importación final.

Pasos de rollback:

1. Activar mantenimiento:

```bash
php artisan down --retry=60
```

2. Restaurar build/código previo (último release estable).
3. Restaurar base de datos desde backup previo al corte.
4. Restaurar assets/media si hubo cambios incompatibles.
5. Limpiar/reconstruir cache del release anterior.
6. Salir de mantenimiento y ejecutar smoke test.

## 6) Entregables de cierre del proyecto

- Acta de UAT firmada por negocio.
- Evidencia de reconciliación (`storage/app/reports/legacy-verify-import-*.csv`).
- Checklist de cutover completado.
- Registro de incidentes (si hubo) y acciones correctivas.

## 7) Comandos de referencia rápida

```bash
php artisan test
php artisan legacy:import-all --chunk=200
php artisan legacy:verify-import --strict --export --sample=20
php artisan optimize:clear
php artisan config:cache && php artisan route:cache && php artisan view:cache
```

## 8) Versión ejecutiva (roles y horarios)

Para ejecución real del día de salida, usa:

- `CIERRE_GO_LIVE_EJECUCION.md`

Incluye:
- agenda por bloques de tiempo,
- responsables por rol,
- matriz Go/No-Go,
- plantilla de acta de salida.
