<?php

namespace App\Http\Controllers;

use App\Models\Download;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DownloadController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        if (!Auth::check()) {
            return response()->json(['message' => 'Não autenticado.'], 401);
        }

        $validated =$request->validate([
            'resource_type'  => ['required', 'in:dataset_csv,image_hd'],
            'search_filters' => ['nullable', 'array'],
        ]);

        $download = Download::create([
            'user_id'        => Auth::id(),
            'resource_type'  => $validated['resource_type'],
            'search_filters' => $validated['search_filters'] ?? [],
            'ip_address'     => $request->ip() ?? '127.0.0.1',
        ]);

        return response()->json([
            'ok' => true,
            'id' => $download->id,
        ], 201);
    }
}
