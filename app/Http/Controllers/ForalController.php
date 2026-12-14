<?php

namespace App\Http\Controllers;

use App\Models\Foral;
use App\Models\Issuer;
use App\Models\Locality;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ForalController extends Controller
{
    private function authorizeEditor(): void
    {
        $role = strtolower(trim((string) Auth::user()?->role));
        abort_if(!in_array($role, ['editor', 'admin'], true), 403);
    }

    public function editorPage(Request $request): View
    {
        $this->authorizeEditor();

        $userId = Auth::id();

        $forais = Foral::with(['localities', 'issuers', 'createdUser', 'editedUser'])
            ->orderBy('title')
            ->orderBy('year')
            ->get();

        $localidades = Locality::withCount('forais')
            ->orderBy('locality')
            ->get();

        $emissores = Issuer::withCount('forais')
            ->orderBy('name')
            ->get();

        $selectedForal = $request->filled('foral_id')
            ? $forais->firstWhere('id', (int) $request->query('foral_id'))
            : null;

        $selectedLocality = $request->filled('locality_id')
            ? $localidades->firstWhere('id', (int) $request->query('locality_id'))
            : null;

        $selectedIssuer = $request->filled('issuer_id')
            ? $emissores->firstWhere('id', (int) $request->query('issuer_id'))
            : null;

        $minhasEdicoesLista = Foral::with('localities')
            ->where(function ($q) use ($userId) {
                $q->where('created_user_id', $userId)
                    ->orWhere('edited_user_id', $userId);
            })
            ->latest('updated_at')
            ->take(10)
            ->get();

        return view('users.editor_page', [
            'totalForais'        => $forais->count(),
            'totalLocalidades'   => $localidades->count(),
            'totalEmissores'     => $emissores->count(),
            'minhasEdicoes'      => Foral::where('created_user_id', $userId)
                ->orWhere('edited_user_id', $userId)
                ->count(),
            'forais'             => $forais,
            'localidades'        => $localidades,
            'emissores'          => $emissores,
            'selectedForal'      => $selectedForal,
            'selectedLocality'   => $selectedLocality,
            'selectedIssuer'     => $selectedIssuer,
            'minhasEdicoesLista' => $minhasEdicoesLista,
        ]);
    }

    public function delete(Foral $foral): View
    {
        $this->authorizeEditor();
        $foral->load(['localities', 'issuers']);

        return view('cruds.crud_forais', [
            'foral'       => $foral,
            'isDelete'    => true,
            'localidades' => Locality::orderBy('locality')->get(),
            'emissores'   => Issuer::orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        $this->authorizeEditor();

        return view('cruds.crud_forais', [
            'localidades' => Locality::orderBy('locality')->get(),
            'emissores'   => Issuer::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorizeEditor();

        $dados = $this->validateForal($request);
        $localityIds = $dados['locality_ids'];
        $issuerIds = $dados['issuer_ids'];
        unset($dados['locality_ids'], $dados['issuer_ids']);

        $dados['created_user_id'] = Auth::id();

        $foral = DB::transaction(function () use ($dados, $localityIds, $issuerIds) {
            $foral = Foral::create($dados);
            $foral->localities()->sync($localityIds);
            $foral->issuers()->sync($issuerIds);
            return $foral;
        });

        return redirect()
            ->route('editor.page', ['foral_id' => $foral->id])
            ->with('status', 'Foral adicionado com sucesso.');
    }

    public function edit(Foral $foral): View
    {
        $this->authorizeEditor();
        $foral->load(['localities', 'issuers']);

        return view('cruds.crud_forais', [
            'foral'       => $foral,
            'localidades' => Locality::orderBy('locality')->get(),
            'emissores'   => Issuer::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Foral $foral): RedirectResponse
    {
        $this->authorizeEditor();

        $dados = $this->validateForal($request);
        $localityIds = $dados['locality_ids'];
        $issuerIds = $dados['issuer_ids'];
        unset($dados['locality_ids'], $dados['issuer_ids']);

        $dados['edited_user_id'] = Auth::id();

        DB::transaction(function () use ($foral, $dados, $localityIds, $issuerIds) {
            $foral->update($dados);
            $foral->localities()->sync($localityIds);
            $foral->issuers()->sync($issuerIds);
            $foral->touch();
        });

        return redirect()
            ->route('editor.page', ['foral_id' => $foral->id])
            ->with('status', 'Foral atualizado com sucesso.');
    }

    public function destroy(Foral $foral): RedirectResponse
    {
        $this->authorizeEditor();

        $foral->delete();

        return redirect()
            ->route('editor.page')
            ->with('status', 'Foral removido com sucesso.');
    }

    private function validateForal(Request $request): array
    {
        $validated = $request->validate([
            'title'              => ['required', 'string', 'max:255'],
            'locality_ids'       => ['required', 'array', 'min:1'],
            'locality_ids.*'     => ['required', 'integer', 'distinct', 'exists:localities,id'],
            'issuer_ids'         => ['required', 'array', 'min:1'],
            'issuer_ids.*'       => ['required', 'integer', 'distinct', 'exists:issuers,id'],
            'year'               => ['required', 'integer', 'min:1', 'max:2100'],
            'date'               => ['nullable', 'string', 'max:50'],
            'source'             => ['nullable', 'string', 'max:255'],
            'volume'             => ['nullable', 'integer'],
            'item'               => ['nullable', 'integer'],
            'page'               => ['nullable', 'integer'],
            'ini_page'           => ['nullable', 'integer'],
            'end_page'           => ['nullable', 'integer'],
            'diploma_family'     => ['nullable', 'string', 'max:255'],
            'handwritten_source' => ['nullable', 'string', 'max:255'],
            'notes'              => ['nullable', 'string'],
            'summary'            => ['nullable', 'string'],
            'transcription'      => ['nullable', 'string'],
        ], [
            'locality_ids.required' => 'Selecione pelo menos uma localidade associada.',
            'locality_ids.min'      => 'Selecione pelo menos uma localidade associada.',
            'issuer_ids.required'   => 'Selecione pelo menos um outorgante.',
            'issuer_ids.min'        => 'Selecione pelo menos um outorgante.',
        ]);

        $validated['year'] = (int) $validated['year'];

        return $validated;
    }
}
