<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Foral;
use Illuminate\Http\JsonResponse;

class ForalApiController extends Controller
{
    public function index(): JsonResponse
    {
        $forais = Foral::with(['issuer', 'locality'])
            ->orderBy('id')
            ->get()
            ->map(function (Foral $f) {
                return [
                    'id'                   => $f->id,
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
                    'locality'             => $f->locality?->locality,
                    'current_municipality' => $f->locality?->current_municipality,
                    'current_district'     => $f->locality?->current_district,
                    'lat'                  => $f->locality?->latitude !== null ? (float) $f->locality->latitude : null,
                    'lon'                  => $f->locality?->longitude !== null ? (float) $f->locality->longitude : null,
                    'issuer'               => $f->issuer?->name,
                    'issuer_type'          => $f->issuer?->type,
                ];
            });

        return response()->json($forais);
    }
}
