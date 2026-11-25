# Guía rápida: importación legacy en MAMP

## 1) Configura la conexión legacy en `.env`
Usa la base del sistema actual (`newserenity`) en MAMP:

```env
LEGACY_DB_HOST=127.0.0.1
LEGACY_DB_PORT=8889
LEGACY_DB_DATABASE=newserenity
LEGACY_DB_USERNAME=root
LEGACY_DB_PASSWORD=root
LEGACY_DB_SOCKET=
```

> Si tu MAMP usa otro puerto/credenciales, ajusta esos valores.

## 2) Verifica migraciones del proyecto Laravel
Desde `newserenity-laravel`:

```bash
php artisan migrate
```

## 3) Ejecuta importación total

```bash
php artisan legacy:import-all
```

Opcional (lotes más pequeños):

```bash
php artisan legacy:import-all --chunk=100
```

## 4) Resultado esperado
Al terminar debes ver mensajes de importación para:
- Ubicaciones
- Tipos de amenidad y amenidades
- Propiedades y pivote amenidades
- Temporadas de tarifas
- Restricciones de tarifas
- Tarifas
- Disponibilidades
- Relación propiedad ↔ restricciones

## 5) Auditoría post-import (recomendado)
Ejecuta el verificador de consistencia:

```bash
php artisan legacy:verify-import
```

Con muestra de IDs faltantes más amplia:

```bash
php artisan legacy:verify-import --sample=20
```

Para generar reporte CSV de reconciliación (conteos + discrepancias + chequeos de calidad):

```bash
php artisan legacy:verify-import --export
```

Si quieres que retorne error cuando existan diferencias:

```bash
php artisan legacy:verify-import --strict
```

## 6) Si falla la conexión
- Revisa que MAMP esté iniciado.
- Confirma puerto MySQL en MAMP (normalmente `8889`).
- Verifica que la base y credenciales existan.
- Prueba nuevamente:

```bash
php artisan legacy:import-all
```

## 7) Hardening recomendado pre go-live
Optimiza caches en ambiente de producción:

```bash
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Verifica redirecciones legacy y headers de seguridad:

```bash
php artisan test tests/Feature/SeoLegacyRedirectsTest.php tests/Feature/SecurityHeadersTest.php
```

## 8) Cierre operativo (UAT + cutover + rollback)
Para la salida a producción usa el playbook completo:

- `CIERRE_GO_LIVE_CHECKLIST.md`

Incluye:
- criterio Go/No-Go,
- checklist UAT,
- secuencia de cutover minuto a minuto,
- verificación post-release,
- plan de rollback.
