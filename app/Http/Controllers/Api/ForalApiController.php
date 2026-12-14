<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Foral;
use App\Models\Locality;
use Illuminate\Http\JsonResponse;

class ForalApiController extends Controller
{
    public function index(): JsonResponse
    {
        $itens = [];

        $forais = Foral::with(['issuers', 'localities'])
            ->orderBy('id')
            ->get();

        foreach ($forais as $f) {
            $issuersList = $f->issuers->map(fn ($em) => [
                'id'   => $em->id,
                'name' => $em->name,
                'type' => $em->type,
            ])->values()->all();

            $issuerNames = $f->issuers->pluck('name')->filter()->implode(', ');
            $issuerTypes = $f->issuers->pluck('type')->filter()->unique()->values()->all();
            $primaryIssuerType = $issuerTypes[0] ?? null;

            $localitiesList = $f->localities->map(fn ($loc) => [
                'id'                   => $loc->id,
                'locality'             => $loc->locality,
                'current_municipality' => $loc->current_municipality,
                'current_district'     => $loc->current_district,
                'lat'                  => $loc->latitude !== null ? (float) $loc->latitude : null,
                'lon'                  => $loc->longitude !== null ? (float) $loc->longitude : null,
            ])->values()->all();

            $localidadesParaMapa = $f->localities->isNotEmpty()
                ? $f->localities
                : collect([null]);

            foreach ($localidadesParaMapa as $loc) {
                /** @var Locality|null $loc */
                $itens[] = [
                    'id'                   => $f->id,
                    'foral_id'             => $f->id,
                    'source'               => $f->source,
                    'volume'               => $f->volume,
                    'item'                 => $f->item,
                    'page'                 => $f->page,
                    'ini_page'             => $f->ini_page,
                    'end_page'             => $f->end_page,
                    'title'                => $f->title,
                    'date'                 => $f->date,
                    'year'                 => $f->year,
                    'diploma_family'       => $f->diploma_family,
                    'handwritten_source'   => $f->handwritten_source,
                    'notes'                => $f->notes,
                    'summary'              => $f->summary,
                    'transcription'        => $f->transcription,
                    'locality'             => $loc?->locality,
                    'current_municipality' => $loc?->current_municipality,
                    'current_district'     => $loc?->current_district,
                    'lat'                  => $loc?->latitude !== null ? (float) $loc->latitude : null,
                    'lon'                  => $loc?->longitude !== null ? (float) $loc->longitude : null,
                    'localities'           => $localitiesList,
                    'issuer'               => $issuerNames !== '' ? $issuerNames : null,
                    'issuer_type'          => $primaryIssuerType,
                    'issuer_types'         => $issuerTypes,
                    'issuers'              => $issuersList,
                ];
            }
        }

        return response()->json($itens);
    }
}
