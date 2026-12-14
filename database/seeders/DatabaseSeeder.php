<?php

namespace Database\Seeders;

use App\Models\Foral;
use App\Models\Issuer;
use App\Models\Locality;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $csvPath = database_path('seeders/data/BD_FORAIS_Seeder.csv');

        if (!file_exists($csvPath)) {
            $this->command->error("Ficheiro CSV não encontrado em: {$csvPath}");
            return;
        }

        $handle = fopen($csvPath, 'r');
        if ($handle === false) {
            $this->command->error("Não foi possível abrir o ficheiro CSV em: {$csvPath}");
            return;
        }

        try {
            // Deteta automaticamente o separador (; ou ,) na primeira linha e volta ao início
            $primeiraLinha = (string) fgets($handle);
            $delimitador = substr_count($primeiraLinha, ';') >= substr_count($primeiraLinha, ',') ? ';' : ',';
            rewind($handle);

            // Linha 1: Cabeçalho em Português (ignorado na inserção da BD, usado apenas nos downloads)
            $headerPt = fgetcsv($handle, 0, $delimitador);

            // Linha 2: Cabeçalho em Inglês (usado para mapear as colunas da BD)
            $headerEn = fgetcsv($handle, 0, $delimitador);
            if (!is_array($headerEn) || count($headerEn) === 0) {
                $this->command->error("Cabeçalho em inglês não encontrado na 2.ª linha do CSV.");
                return;
            }
            $headerEn = array_map(
                fn ($col) => trim((string) preg_replace('/^\xEF\xBB\xBF/', '', (string) $col)),
                $headerEn
            );

            // Limpa apenas as tabelas de dados, mantendo 'users' intactos
            Schema::disableForeignKeyConstraints();
            Foral::truncate();
            Issuer::truncate();
            Locality::truncate();
            Schema::enableForeignKeyConstraints();

            $autor = User::whereIn('role', ['admin', 'editor'])->first() ?? User::first();
            $autorId = $autor?->id;
        } catch (\Throwable $e) {
            fclose($handle);
            Schema::enableForeignKeyConstraints();
            $this->command->error("Erro na preparação/limpeza antes de importar: " . $e->getMessage());
            return;
        }

        $totalImportados = 0;
        $numeroLinhaCsv = 2; // Já lemos as linhas 1 (PT) e 2 (EN)

        while (($dados = fgetcsv($handle, 0, $delimitador)) !== false) {
            $numeroLinhaCsv++;

            if (count(array_filter($dados, fn ($v) => trim((string) $v) !== '')) === 0) {
                continue;
            }

            $dados = array_pad($dados, count($headerEn), null);
            $row = array_combine($headerEn, array_slice($dados, 0, count($headerEn)));

            $limpar = fn ($key) => isset($row[$key]) && trim((string) $row[$key]) !== ''
                ? trim((string) $row[$key])
                : null;

            $toInt = fn ($key) => ($val = $limpar($key)) !== null && is_numeric($val)
                ? (int) $val
                : null;

            $toCoord = fn ($key) => ($val = $limpar($key)) !== null
                ? (float) str_replace(',', '.', $val)
                : 0.0;

            try {
                // 1. Localidade
                $localityName = $limpar('locality') ?? 'Desconhecida';
                $municipality = $limpar('current_municipality') ?? $localityName;
                $district = $limpar('current_district') ?? 'Desconhecido';
                $lat = $toCoord('latitude');
                $lon = $toCoord('longitude');

                $locality = Locality::firstOrCreate(
                    [
                        'locality'             => $localityName,
                        'current_municipality' => $municipality,
                        'latitude'             => $lat,
                        'longitude'            => $lon,
                    ],
                    [
                        'current_district' => $district,
                    ]
                );

                // 2. Emissor (normalizado para o enum atualizado)
                $issuerName = $limpar('issuer') ?? 'Desconhecido';
                $issuerType = $this->normalizarTipoEmissor($limpar('type'));

                $issuer = Issuer::firstOrCreate(
                    ['name' => $issuerName],
                    ['type' => $issuerType]
                );

                // 3. Foral
                Foral::create([
                    'created_user_id'    => $autorId,
                    'issuer_id'          => $issuer->id,
                    'locality_id'        => $locality->id,
                    'source'             => $limpar('source'),
                    'volume'             => $toInt('volume'),
                    'item'               => $toInt('item'),
                    'page'               => $toInt('page'),
                    'ini_page'           => $toInt('ini_page'),
                    'end_page'           => $toInt('end_page'),
                    'title'              => $limpar('title'),
                    'date'               => $limpar('date'),
                    'year'               => $toInt('year'),
                    'diploma_family'     => $limpar('diploma_family'),
                    'handwritten_source' => $limpar('handwritten_source'),
                    'notes'              => $limpar('notes'),
                    'summary'            => $limpar('summary'),
                    'transcription'      => $limpar('transcription'),
                ]);

                $totalImportados++;
            } catch (\Throwable $e) {
                fclose($handle);
                $tituloErro = $limpar('title') ?? 'sem título';
                $this->command->error(
                    "Erro na linha {$numeroLinhaCsv} do CSV ({$tituloErro}) após {$totalImportados} registos: " . $e->getMessage()
                );
                return;
            }
        }

        fclose($handle);
        $this->command->info("Importação concluída: {$totalImportados} registos inseridos (users mantidos).");
    }

    private function normalizarTipoEmissor(?string $tipo): string
    {
        $t = mb_strtolower(trim((string) $tipo));

        return match (true) {
            str_contains($t, 'conde') || str_contains($t, 'portucale') => 'Condes de Portucale',
            str_contains($t, 'ordem') || str_contains($t, 'militar')   => 'Ordens Militares',
            str_contains($t, 'clero')                                  => 'Clero',
            str_contains($t, 'nobrez')                                 => 'Nobreza',
            default                                                    => 'Reis de Portugal',
        };
    }
}
