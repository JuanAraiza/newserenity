<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class LegacyImportAll extends Command
{
    protected $signature = 'legacy:import-all {--chunk=200}';

    protected $description = 'Ejecuta la importación total desde la base legacy (catálogo, tarifas y disponibilidad).';

    public function handle(): int
    {
        $chunk = (int) $this->option('chunk');

        if ($chunk < 1) {
            $this->error('La opción --chunk debe ser mayor a 0.');

            return self::FAILURE;
        }

        $this->info('Verificando conexión a base legacy...');

        try {
            DB::connection('legacy')->getPdo();
        } catch (\Throwable $exception) {
            $this->error('No se pudo conectar a la base legacy. Revisa variables LEGACY_DB_* en .env.');
            $this->line('Detalle: '.$exception->getMessage());

            return self::FAILURE;
        }

        $this->info('Conexión legacy OK. Iniciando importación total...');

        $result = $this->call('legacy:import-core', [
            '--chunk' => $chunk,
        ]);

        if ($result !== self::SUCCESS) {
            $this->error('La importación total finalizó con errores.');

            return self::FAILURE;
        }

        $this->info('Importación total completada correctamente.');

        return self::SUCCESS;
    }
}
