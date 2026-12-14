<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('forals') || !Schema::hasTable('foral_locality') || !Schema::hasTable('foral_issuer')) {
            return;
        }

        $registos = DB::table('forals')->orderBy('id')->get();
        $agora = now();

        $grupos = [];
        foreach ($registos as $row) {
            $temChaveDiploma = trim((string) ($row->title ?? '')) !== '' && $row->year !== null;

            $chave = $temChaveDiploma
                ? implode('|', [
                    trim((string) ($row->source ?? '')),
                    trim((string) ($row->volume ?? '')),
                    trim((string) ($row->item ?? '')),
                    trim((string) ($row->title ?? '')),
                    trim((string) ($row->date ?? '')),
                    trim((string) ($row->year ?? '')),
                ])
                : 'unico_' . $row->id;

            $grupos[$chave][] = $row;
        }

        $camposMetadados = [
            'source',
            'volume',
            'item',
            'page',
            'ini_page',
            'end_page',
            'date',
            'diploma_family',
            'handwritten_source',
            'notes',
            'summary',
            'transcription',
            'edited_user_id',
        ];

        $idsParaRemover = [];

        foreach ($grupos as $linhasGrupo) {
            if (count($linhasGrupo) <= 1) {
                continue;
            }

            $principal = $linhasGrupo[0];
            $groupIds = array_map(fn ($r) => $r->id, $linhasGrupo);
            $atualizacoes = [];

            foreach ($linhasGrupo as $idx => $linha) {
                if ($idx === 0) {
                    continue;
                }

                $idsParaRemover[] = $linha->id;

                foreach ($camposMetadados as $campo) {
                    $valorAtual = $atualizacoes[$campo] ?? $principal->$campo;
                    $valorNovo = $linha->$campo;

                    if (($valorAtual === null || $valorAtual === '') && $valorNovo !== null && $valorNovo !== '') {
                        $atualizacoes[$campo] = $valorNovo;
                    }
                }
            }

            if (!empty($atualizacoes)) {
                DB::table('forals')
                    ->where('id', $principal->id)
                    ->update($atualizacoes);
            }

            $localityIds = DB::table('foral_locality')
                ->whereIn('foral_id', $groupIds)
                ->pluck('locality_id')
                ->unique()
                ->all();

            foreach ($localityIds as $locId) {
                DB::table('foral_locality')->insertOrIgnore([
                    'foral_id'    => $principal->id,
                    'locality_id' => $locId,
                    'created_at'  => $agora,
                    'updated_at'  => $agora,
                ]);
            }

            $issuerIds = DB::table('foral_issuer')
                ->whereIn('foral_id', $groupIds)
                ->pluck('issuer_id')
                ->unique()
                ->all();

            foreach ($issuerIds as $issId) {
                DB::table('foral_issuer')->insertOrIgnore([
                    'foral_id'   => $principal->id,
                    'issuer_id'  => $issId,
                    'created_at' => $agora,
                    'updated_at' => $agora,
                ]);
            }
        }

        if (!empty($idsParaRemover)) {
            DB::table('foral_locality')->whereIn('foral_id', $idsParaRemover)->delete();
            DB::table('foral_issuer')->whereIn('foral_id', $idsParaRemover)->delete();
            DB::table('forals')->whereIn('id', $idsParaRemover)->delete();
        }
    }

    public function down(): void
    {
        // Consolidação de dados sem reversão destrutiva
    }
};
