<?php

namespace App\Console\Commands;

use App\Models\Amenity;
use App\Models\AmenityType;
use App\Models\Location;
use App\Models\Property;
use App\Models\PropertyImage;
use App\Models\PropertyRate;
use App\Models\RateRestriction;
use App\Models\RateSeason;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class LegacyImportCore extends Command
{
    protected $signature = 'legacy:import-core {--chunk=200}';

    protected $description = 'Importa catálogo núcleo desde la base legacy';

    public function handle(): int
    {
        $chunk = (int) $this->option('chunk');

        $this->info('Iniciando importación núcleo legacy...');

        DB::connection('legacy')->table('ubicaciones')
            ->orderBy('id')
            ->chunk($chunk, function ($rows): void {
                foreach ($rows as $row) {
                    Location::updateOrCreate(
                        ['legacy_id' => $row->id],
                        [
                            'name' => trim((string) $row->nombre),
                            'slug' => Str::slug((string) $row->nombre . '-' . $row->id),
                            'is_active' => true,
                        ]
                    );
                }
            });

        $this->info('Ubicaciones importadas.');

        DB::connection('legacy')->table('amenidades_tipos')
            ->orderBy('id')
            ->chunk($chunk, function ($rows): void {
                foreach ($rows as $row) {
                    AmenityType::updateOrCreate(
                        ['legacy_id' => $row->id],
                        [
                            'name' => trim((string) $row->nombre),
                            'sort_order' => (int) ($row->orden ?? 0),
                        ]
                    );
                }
            });

        $this->info('Tipos de amenidad importados.');

        DB::connection('legacy')->table('amenidades')
            ->orderBy('id')
            ->chunk($chunk, function ($rows): void {
                foreach ($rows as $row) {
                    $type = AmenityType::where('legacy_id', $row->tipo)->first();
                    if (!$type) {
                        continue;
                    }

                    Amenity::updateOrCreate(
                        ['legacy_id' => $row->id],
                        [
                            'amenity_type_id' => $type->id,
                            'name' => trim((string) $row->nombre),
                            'sort_order' => (int) ($row->orden ?? 0),
                            'is_active' => true,
                        ]
                    );
                }
            });

        $this->info('Amenidades importadas.');

        DB::connection('legacy')->table('propiedades')
            ->orderBy('id')
            ->chunk($chunk, function ($rows): void {
                foreach ($rows as $row) {
                    $locationId = null;
                    if (!empty($row->ubicacion_id)) {
                        $location = Location::where('legacy_id', $row->ubicacion_id)->first();
                        $locationId = $location?->id;
                    }

                    $property = Property::updateOrCreate(
                        ['legacy_id' => $row->id],
                        [
                            'location_id' => $locationId,
                            'name' => trim((string) $row->nombre),
                            'slug' => $this->resolvePropertySlug($row),
                            'short_description' => $this->nullableString($row->descripcion_corta),
                            'description' => $this->nullableString($row->descripcion_larga),
                            'bedrooms' => $this->nullableInt($row->habitaciones),
                            'bathrooms' => $this->nullableDecimal($row->banos),
                            'half_bathrooms' => $this->nullableInt($row->mediosbanos),
                            'guests' => $this->nullableInt($row->ocupantes),
                            'price_daily' => $this->nullableDecimal($row->precio_diario),
                            'price_weekly' => $this->nullableDecimal($row->precio_semanal),
                            'youtube_url' => $this->nullableString($row->youtube_url),
                            'map_lat' => $this->nullableDecimal($row->map_lat),
                            'map_lng' => $this->nullableDecimal($row->map_lng),
                            'show_map' => (bool) ($row->show_map ?? 1),
                            'show_availability' => (bool) ($row->show_disponibilidad ?? 1),
                            'is_featured' => (bool) ($row->featured ?? 0),
                            'is_published' => (bool) ($row->status ?? 0),
                            'is_long_term' => (bool) ($row->longterm ?? 0),
                            'meta_title' => $this->nullableString($row->meta_title),
                            'meta_description' => $this->nullableString($row->meta_description),
                        ]
                    );

                    $legacyAmenityIds = DB::connection('legacy')
                        ->table('propiedades_amenidades')
                        ->where('propiedad_id', $row->id)
                        ->where('value', 1)
                        ->pluck('amenidad_id')
                        ->all();

                    if (!empty($legacyAmenityIds)) {
                        $amenityIds = Amenity::whereIn('legacy_id', $legacyAmenityIds)->pluck('id')->all();
                        $property->amenities()->sync($amenityIds);
                    }
                }
            });

        $this->info('Propiedades y pivote de amenidades importados.');

        if ($this->legacyTableExists('propiedades_imagenes')) {
            $importedImages = 0;
            $skippedMissingFiles = 0;
            $skippedWithoutProperty = 0;

            DB::connection('legacy')->table('propiedades_imagenes')
                ->orderBy('id')
                ->chunk($chunk, function ($rows) use (&$importedImages, &$skippedMissingFiles, &$skippedWithoutProperty): void {
                    foreach ($rows as $row) {
                        $legacyImageId = (int) ($this->legacyValue($row, 'id') ?? 0);
                        $legacyPropertyId = $this->legacyValue($row, 'propiedad_id');
                        if (! $legacyPropertyId) {
                            continue;
                        }

                        $propertyId = Property::where('legacy_id', (int) $legacyPropertyId)->value('id');
                        if (! $propertyId) {
                            $skippedWithoutProperty++;
                            continue;
                        }

                        $fileName = $this->nullableString($this->legacyValue($row, 'archivo'));
                        if (! $fileName) {
                            continue;
                        }

                        $relativePath = 'legacy/properties/'.$fileName;
                        if (! $this->ensureLegacyPropertyImageAvailable($fileName, $relativePath)) {
                            $skippedMissingFiles++;

                            if ($legacyImageId > 0) {
                                PropertyImage::where('legacy_id', $legacyImageId)->delete();
                            }

                            continue;
                        }

                        $sortOrder = (int) ($this->legacyValue($row, 'orden') ?? 0);

                        PropertyImage::updateOrCreate(
                            ['legacy_id' => $legacyImageId],
                            [
                                'property_id' => $propertyId,
                                'path' => $relativePath,
                                'sort_order' => $sortOrder,
                                'is_cover' => $sortOrder === 0,
                            ]
                        );

                        $importedImages++;
                    }
                });

            $this->info("Imágenes de propiedades importadas: {$importedImages}.");
            $this->line("- Omitidas por archivo faltante: {$skippedMissingFiles}");
            $this->line("- Omitidas por propiedad no mapeada: {$skippedWithoutProperty}");
        } else {
            $this->warn('Tabla legacy propiedades_imagenes no encontrada. Se omite importación de imágenes.');
        }

        if ($this->legacyTableExists('tarifas_temporadas')) {
            DB::connection('legacy')->table('tarifas_temporadas')
                ->orderBy('id')
                ->chunk($chunk, function ($rows): void {
                    foreach ($rows as $row) {
                        RateSeason::updateOrCreate(
                            ['legacy_id' => $this->legacyValue($row, 'id')],
                            [
                                'name' => trim((string) ($this->legacyValue($row, 'temporada') ?? 'Temporada ' . $this->legacyValue($row, 'id'))),
                                'sort_order' => (int) ($this->legacyValue($row, 'orden') ?? 0),
                                'is_active' => true,
                            ]
                        );
                    }
                });

            $this->info('Temporadas de tarifas importadas.');
        } else {
            $this->warn('Tabla legacy tarifas_temporadas no encontrada. Se omite importación de temporadas.');
        }

        if ($this->legacyTableExists('tarifas_restricciones')) {
            DB::connection('legacy')->table('tarifas_restricciones')
                ->orderBy('id')
                ->chunk($chunk, function ($rows): void {
                    foreach ($rows as $row) {
                        RateRestriction::updateOrCreate(
                            ['legacy_id' => $this->legacyValue($row, 'id')],
                            [
                                'name' => trim((string) ($this->legacyValue($row, 'restriccion') ?? 'Restricción ' . $this->legacyValue($row, 'id'))),
                                'sort_order' => (int) ($this->legacyValue($row, 'orden') ?? 0),
                                'is_active' => true,
                            ]
                        );
                    }
                });

            $this->info('Restricciones de tarifas importadas.');
        } else {
            $this->warn('Tabla legacy tarifas_restricciones no encontrada. Se omite importación de restricciones.');
        }

        if ($this->legacyTableExists('tarifas')) {
            DB::connection('legacy')->table('tarifas')
                ->orderBy('id')
                ->chunk($chunk, function ($rows): void {
                    foreach ($rows as $index => $row) {
                        $legacyPropertyId = $this->legacyValue($row, 'propiedad_id');
                        if (! $legacyPropertyId) {
                            continue;
                        }

                        $property = Property::where('legacy_id', $legacyPropertyId)->first();
                        if (! $property) {
                            continue;
                        }

                        $legacySeasonId = $this->legacyValue($row, 'tarifa_temporada_id');
                        $seasonId = null;
                        if (! empty($legacySeasonId)) {
                            $seasonId = RateSeason::where('legacy_id', $legacySeasonId)->value('id');
                        }

                        $seasonName = $this->legacyValue($row, 'temporada');

                        PropertyRate::updateOrCreate(
                            ['legacy_id' => $this->legacyValue($row, 'id')],
                            [
                                'property_id' => $property->id,
                                'rate_season_id' => $seasonId,
                                'season_name' => filled($seasonName) ? trim((string) $seasonName) : null,
                                'daily_rate' => $this->legacyValue($row, 'diario'),
                                'weekly_rate' => $this->legacyValue($row, 'semanal'),
                                'monthly_rate' => $this->legacyValue($row, 'mensual'),
                                'minimum_nights' => $this->legacyValue($row, 'minimo'),
                                'sort_order' => (int) ($this->legacyValue($row, 'orden') ?? ($index + 1)),
                                'is_active' => true,
                            ]
                        );
                    }
                });

            $this->info('Tarifas importadas.');
        } else {
            $this->warn('Tabla legacy tarifas no encontrada. Se omite importación de tarifas.');
        }

        if ($this->legacyTableExists('propiedades_disponibilidad')) {
            DB::connection('legacy')->table('propiedades_disponibilidad')
                ->orderBy('id')
                ->chunk($chunk, function ($rows): void {
                    foreach ($rows as $row) {
                        $legacyPropertyId = $this->legacyValue($row, 'propiedad_id');
                        if (! $legacyPropertyId) {
                            continue;
                        }

                        $property = Property::where('legacy_id', $legacyPropertyId)->first();
                        if (! $property) {
                            continue;
                        }

                        $startDate = $this->legacyValue($row, 'inicio');
                        $endDate = $this->legacyValue($row, 'fin');
                        if (! $startDate || ! $endDate) {
                            continue;
                        }

                        DB::table('property_availabilities')->updateOrInsert(
                            ['legacy_id' => $this->legacyValue($row, 'id')],
                            [
                                'property_id' => $property->id,
                                'start_date' => $startDate,
                                'end_date' => $endDate,
                                'title' => $this->legacyValue($row, 'nombre'),
                                'type' => (string) ($this->legacyValue($row, 'tipo') ?? ''),
                                'is_active' => true,
                                'updated_at' => now(),
                                'created_at' => now(),
                            ]
                        );
                    }
                });

            $this->info('Disponibilidades importadas.');
        } else {
            $this->warn('Tabla legacy propiedades_disponibilidad no encontrada. Se omite importación de disponibilidad.');
        }

        if ($this->legacyTableExists('propiedades_tarifas_restricciones')) {
            DB::connection('legacy')->table('propiedades_tarifas_restricciones')
                ->orderBy('propiedad_id')
                ->chunk($chunk, function ($rows): void {
                    foreach ($rows as $row) {
                        $legacyPropertyId = $this->legacyValue($row, 'propiedad_id');
                        $legacyRestrictionId = $this->legacyValue($row, 'restriccion_id');

                        if (! $legacyPropertyId || ! $legacyRestrictionId) {
                            continue;
                        }

                        $property = Property::where('legacy_id', $legacyPropertyId)->first();
                        $restriction = RateRestriction::where('legacy_id', $legacyRestrictionId)->first();

                        if (! $property || ! $restriction) {
                            continue;
                        }

                        DB::table('property_rate_restriction')->updateOrInsert(
                            [
                                'property_id' => $property->id,
                                'rate_restriction_id' => $restriction->id,
                            ],
                            [
                                'created_at' => now(),
                                'updated_at' => now(),
                            ]
                        );
                    }
                });

            $this->info('Relaciones de restricciones por propiedad importadas.');
        } else {
            $this->warn('Tabla legacy propiedades_tarifas_restricciones no encontrada. Se omite pivote de restricciones.');
        }

        $this->info('Importación finalizada.');

        return self::SUCCESS;
    }

    private function legacyTableExists(string $table): bool
    {
        return Schema::connection('legacy')->hasTable($table);
    }

    private function legacyValue(object $row, string $key): mixed
    {
        return property_exists($row, $key) ? $row->{$key} : null;
    }

    private function nullableString(mixed $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $string = trim((string) $value);

        return $string === '' ? null : $string;
    }

    private function nullableInt(mixed $value): ?int
    {
        if ($value === null || $value === '') {
            return null;
        }

        return (int) $value;
    }

    private function nullableDecimal(mixed $value): ?float
    {
        if ($value === null) {
            return null;
        }

        $normalized = str_replace(',', '.', trim((string) $value));

        if ($normalized === '') {
            return null;
        }

        if (! is_numeric($normalized)) {
            return null;
        }

        return (float) $normalized;
    }

    private function resolvePropertySlug(object $row): string
    {
        $legacyId = (int) $row->id;

        $baseSlug = filled($row->url)
            ? trim((string) $row->url)
            : Str::slug((string) $row->nombre . '-' . $legacyId);

        if ($baseSlug === '') {
            $baseSlug = 'propiedad-' . $legacyId;
        }

        $slugInUseByOther = Property::query()
            ->where('slug', $baseSlug)
            ->where(function ($query) use ($legacyId): void {
                $query->whereNull('legacy_id')->orWhere('legacy_id', '!=', $legacyId);
            })
            ->exists();

        if (! $slugInUseByOther) {
            return $baseSlug;
        }

        return $baseSlug . '-' . $legacyId;
    }

    private function ensureLegacyPropertyImageAvailable(string $fileName, string $relativePath): bool
    {
        $absoluteDestination = storage_path('app/public/'.$relativePath);

        if (File::exists($absoluteDestination)) {
            return true;
        }

        foreach ($this->legacyImageSourceDirectories() as $sourceDirectory) {
            $absoluteSource = rtrim($sourceDirectory, DIRECTORY_SEPARATOR).DIRECTORY_SEPARATOR.$fileName;

            if (! File::exists($absoluteSource)) {
                continue;
            }

            File::ensureDirectoryExists(dirname($absoluteDestination));
            File::copy($absoluteSource, $absoluteDestination);

            return true;
        }

        return false;
    }

    /**
     * @return array<int, string>
     */
    private function legacyImageSourceDirectories(): array
    {
        $configured = env('LEGACY_IMAGES_PATH');

        $candidates = array_filter([
            $configured,
            base_path('../newserenity/imagenes/propiedades/grande'),
            base_path('../newserenity/imagenes/propiedades/slide'),
            base_path('../newserenity/imagenes/propiedades/thumb'),
            base_path('../newserenity/imagenes/rentals'),
            base_path('../newserenity/imagenes/rentals/thumbs'),
        ]);

        return array_values(array_filter($candidates, static fn (string $path): bool => File::isDirectory($path)));
    }
}
