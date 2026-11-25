<?php

namespace App\Console\Commands;

use App\Models\Amenity;
use App\Models\AmenityType;
use App\Models\Location;
use App\Models\Property;
use App\Models\PropertyImage;
use App\Models\PropertyAvailability;
use App\Models\PropertyRate;
use App\Models\RateRestriction;
use App\Models\RateSeason;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class LegacyVerifyImport extends Command
{
    protected $signature = 'legacy:verify-import
                            {--strict : Retorna error si hay diferencias}
                            {--sample=5 : Cantidad de IDs de muestra por entidad}
                            {--export : Exporta reporte CSV en storage/app/reports}';

    protected $description = 'Audita la importación comparando conteos legacy vs Laravel y detecta registros sin mapear.';

    public function handle(): int
    {
        $sampleLimit = max(1, (int) $this->option('sample'));

        $this->info('Verificando conexión a base legacy...');

        try {
            DB::connection('legacy')->getPdo();
        } catch (\Throwable $exception) {
            $this->error('No se pudo conectar a la base legacy. Revisa variables LEGACY_DB_* en .env.');
            $this->line('Detalle: '.$exception->getMessage());

            return self::FAILURE;
        }

        $rows = [];

        $rows[] = $this->buildRow('Ubicaciones', 'ubicaciones', Location::query()->count(), Location::query()->whereNotNull('legacy_id')->count());
        $rows[] = $this->buildRow('Tipos amenidad', 'amenidades_tipos', AmenityType::query()->count(), AmenityType::query()->whereNotNull('legacy_id')->count());
        $rows[] = $this->buildRow('Amenidades', 'amenidades', Amenity::query()->count(), Amenity::query()->whereNotNull('legacy_id')->count());
        $rows[] = $this->buildRow('Propiedades', 'propiedades', Property::query()->count(), Property::query()->whereNotNull('legacy_id')->count());
        $rows[] = $this->buildRow('Temporadas tarifa', 'tarifas_temporadas', RateSeason::query()->count(), RateSeason::query()->whereNotNull('legacy_id')->count());
        $rows[] = $this->buildRow('Restricciones tarifa', 'tarifas_restricciones', RateRestriction::query()->count(), RateRestriction::query()->whereNotNull('legacy_id')->count());
        $rows[] = $this->buildRow('Tarifas', 'tarifas', PropertyRate::query()->count(), PropertyRate::query()->whereNotNull('legacy_id')->count());
        $rows[] = $this->buildRow('Disponibilidades', 'propiedades_disponibilidad', PropertyAvailability::query()->count(), PropertyAvailability::query()->whereNotNull('legacy_id')->count());
        $rows[] = $this->buildRow('Imágenes propiedades', 'propiedades_imagenes', PropertyImage::query()->count(), PropertyImage::query()->whereNotNull('legacy_id')->count());

        $legacyPivotCount = $this->legacyTableExists('propiedades_tarifas_restricciones')
            ? (int) DB::connection('legacy')->table('propiedades_tarifas_restricciones')->count()
            : null;
        $laravelPivotCount = (int) DB::table('property_rate_restriction')->count();
        $pivotDelta = $legacyPivotCount === null ? 'N/A' : (string) ($laravelPivotCount - $legacyPivotCount);

        $rows[] = [
            'Entidad' => 'Pivote prop/restricción',
            'Legacy' => $legacyPivotCount === null ? 'N/A' : (string) $legacyPivotCount,
            'Laravel' => (string) $laravelPivotCount,
            'Con legacy_id' => 'N/A',
            'Diferencia' => $pivotDelta,
            'Estado' => $legacyPivotCount === null
                ? 'LEGACY AUSENTE'
                : ($laravelPivotCount === $legacyPivotCount ? 'OK' : 'REVISAR'),
        ];

        $this->table(
            ['Entidad', 'Legacy', 'Laravel', 'Con legacy_id', 'Diferencia', 'Estado'],
            $rows
        );

        $summary = $this->buildSummary($rows);
        $discrepancySamples = $this->buildDiscrepancySamples($sampleLimit);
        $qualityChecks = $this->buildQualityChecks();

        $this->newLine();
        $this->line('Resumen:');
        $this->line('- Entidades OK: '.$summary['ok']);
        $this->line('- Entidades a revisar: '.$summary['review']);
        $this->line('- Entidades legacy ausente: '.$summary['missing_legacy']);

        if ($summary['review'] > 0) {
            $this->warn('Se detectaron diferencias. Revisa las entidades marcadas como REVISAR.');
        } else {
            $this->info('Verificación completada sin diferencias en entidades disponibles.');
        }

        $this->renderDiscrepancySamples($discrepancySamples);
        $this->renderQualityChecks($qualityChecks);

        if ($this->option('export')) {
            $exportPath = $this->exportCsvReport($rows, $discrepancySamples, $qualityChecks);
            $this->info('Reporte CSV exportado en: '.$exportPath);
        }

        if ($this->option('strict') && $summary['review'] > 0) {
            return self::FAILURE;
        }

        return self::SUCCESS;
    }

    private function buildRow(string $label, string $legacyTable, int $laravelCount, int $mappedCount): array
    {
        if (! $this->legacyTableExists($legacyTable)) {
            return [
                'Entidad' => $label,
                'Legacy' => 'N/A',
                'Laravel' => (string) $laravelCount,
                'Con legacy_id' => (string) $mappedCount,
                'Diferencia' => 'N/A',
                'Estado' => 'LEGACY AUSENTE',
            ];
        }

        $legacyCount = (int) DB::connection('legacy')->table($legacyTable)->count();
        $delta = $laravelCount - $legacyCount;

        $status = $delta === 0 ? 'OK' : 'REVISAR';

        return [
            'Entidad' => $label,
            'Legacy' => (string) $legacyCount,
            'Laravel' => (string) $laravelCount,
            'Con legacy_id' => (string) $mappedCount,
            'Diferencia' => (string) $delta,
            'Estado' => $status,
        ];
    }

    private function legacyTableExists(string $table): bool
    {
        return Schema::connection('legacy')->hasTable($table);
    }

    private function buildSummary(array $rows): array
    {
        $summary = [
            'ok' => 0,
            'review' => 0,
            'missing_legacy' => 0,
        ];

        foreach ($rows as $row) {
            if ($row['Estado'] === 'OK') {
                $summary['ok']++;
                continue;
            }

            if ($row['Estado'] === 'LEGACY AUSENTE') {
                $summary['missing_legacy']++;
                continue;
            }

            $summary['review']++;
        }

        return $summary;
    }

    private function buildDiscrepancySamples(int $sampleLimit): array
    {
        return [
            [
                'Entidad' => 'Propiedades faltantes en Laravel',
                'IDs' => $this->formatIds($this->missingLegacyIds('propiedades', Property::query()->whereNotNull('legacy_id')->pluck('legacy_id')->map(fn ($id): int => (int) $id)->all(), $sampleLimit)),
            ],
            [
                'Entidad' => 'Ubicaciones faltantes en Laravel',
                'IDs' => $this->formatIds($this->missingLegacyIds('ubicaciones', Location::query()->whereNotNull('legacy_id')->pluck('legacy_id')->map(fn ($id): int => (int) $id)->all(), $sampleLimit)),
            ],
            [
                'Entidad' => 'Amenidades faltantes en Laravel',
                'IDs' => $this->formatIds($this->missingLegacyIds('amenidades', Amenity::query()->whereNotNull('legacy_id')->pluck('legacy_id')->map(fn ($id): int => (int) $id)->all(), $sampleLimit)),
            ],
        ];
    }

    private function missingLegacyIds(string $legacyTable, array $mappedLegacyIds, int $sampleLimit): array
    {
        if (! $this->legacyTableExists($legacyTable)) {
            return [];
        }

        $legacyIds = DB::connection('legacy')
            ->table($legacyTable)
            ->orderBy('id')
            ->pluck('id')
            ->map(fn ($id): int => (int) $id)
            ->all();

        $missing = array_values(array_diff($legacyIds, $mappedLegacyIds));

        return array_slice($missing, 0, $sampleLimit);
    }

    private function formatIds(array $ids): string
    {
        if ($ids === []) {
            return 'Sin faltantes';
        }

        return implode(', ', $ids);
    }

    private function renderDiscrepancySamples(array $samples): void
    {
        $this->newLine();
        $this->line('Muestras de discrepancias (legacy → Laravel):');
        $this->table(['Entidad', 'IDs'], $samples);
    }

    private function buildQualityChecks(): array
    {
        $propertiesWithoutLocation = Property::query()->whereNull('location_id')->count();
        $propertiesWithoutImages = Property::query()->doesntHave('images')->count();

        $propertiesWithMultipleCover = PropertyImage::query()
            ->select('property_id', DB::raw('COUNT(*) as cover_count'))
            ->where('is_cover', true)
            ->groupBy('property_id')
            ->havingRaw('COUNT(*) > 1')
            ->count();

        $orphanImages = PropertyImage::query()->whereDoesntHave('property')->count();

        return [
            ['Chequeo' => 'Propiedades sin ubicación', 'Total' => (string) $propertiesWithoutLocation, 'Estado' => $propertiesWithoutLocation === 0 ? 'OK' : 'REVISAR'],
            ['Chequeo' => 'Propiedades sin imágenes', 'Total' => (string) $propertiesWithoutImages, 'Estado' => $propertiesWithoutImages === 0 ? 'OK' : 'REVISAR'],
            ['Chequeo' => 'Propiedades con múltiples portadas', 'Total' => (string) $propertiesWithMultipleCover, 'Estado' => $propertiesWithMultipleCover === 0 ? 'OK' : 'REVISAR'],
            ['Chequeo' => 'Imágenes huérfanas', 'Total' => (string) $orphanImages, 'Estado' => $orphanImages === 0 ? 'OK' : 'REVISAR'],
        ];
    }

    private function renderQualityChecks(array $checks): void
    {
        $this->newLine();
        $this->line('Chequeos de calidad de datos migrados:');
        $this->table(['Chequeo', 'Total', 'Estado'], $checks);
    }

    private function exportCsvReport(array $rows, array $samples, array $qualityChecks): string
    {
        $directory = storage_path('app/reports');
        File::ensureDirectoryExists($directory);

        $filePath = $directory.'/legacy-verify-import-'.now()->format('Ymd-His').'-'.Str::lower(Str::random(5)).'.csv';

        $handle = fopen($filePath, 'w');

        fputcsv($handle, ['Resumen de entidades']);
        fputcsv($handle, ['Entidad', 'Legacy', 'Laravel', 'Con legacy_id', 'Diferencia', 'Estado']);
        foreach ($rows as $row) {
            fputcsv($handle, [
                $row['Entidad'],
                $row['Legacy'],
                $row['Laravel'],
                $row['Con legacy_id'],
                $row['Diferencia'],
                $row['Estado'],
            ]);
        }

        fputcsv($handle, []);
        fputcsv($handle, ['Muestras de discrepancias']);
        fputcsv($handle, ['Entidad', 'IDs']);
        foreach ($samples as $sample) {
            fputcsv($handle, [$sample['Entidad'], $sample['IDs']]);
        }

        fputcsv($handle, []);
        fputcsv($handle, ['Chequeos de calidad']);
        fputcsv($handle, ['Chequeo', 'Total', 'Estado']);
        foreach ($qualityChecks as $check) {
            fputcsv($handle, [$check['Chequeo'], $check['Total'], $check['Estado']]);
        }

        fclose($handle);

        return $filePath;
    }
}
