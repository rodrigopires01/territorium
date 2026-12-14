<?php

namespace App\Http\Controllers;

use App\Models\Foral;
use App\Models\Issuer;
use App\Models\Locality;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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

        $forais = Foral::with(['locality', 'issuer', 'createdUser', 'editedUser'])
            ->orderBy('title')
            ->orderBy('year')
            ->get();

        $localidades = Locality::withCount('forais')
            ->orderBy('locality')
            ->get();

        $emissores = Issuer::withCount('forais')
            ->orderBy('name')
            ->get();

        // Só carrega a ficha quando o utilizador escolhe um registo no dropdown
        $selectedForal = $request->filled('foral_id')
            ? $forais->firstWhere('id', (int) $request->query('foral_id'))
            : null;

        $selectedLocality = $request->filled('locality_id')
            ? $localidades->firstWhere('id', (int) $request->query('locality_id'))
            : null;

        $selectedIssuer = $request->filled('issuer_id')
            ? $emissores->firstWhere('id', (int) $request->query('issuer_id'))
            : null;

        $minhasEdicoesLista = Foral::with('locality')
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
        $dados['created_user_id'] = Auth::id();

        $foral = Foral::create($dados);

        return redirect()
            ->route('editor.page', ['foral_id' => $foral->id])
            ->with('status', 'Foral adicionado com sucesso.');
    }

    public function edit(Foral $foral): View
    {
        $this->authorizeEditor();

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
        $dados['edited_user_id'] = Auth::id();

        $foral->update($dados);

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
            'locality_id'        => ['required', 'exists:localities,id'],
            'issuer_id'          => ['required', 'exists:issuers,id'],
            'year'               => ['required', 'string', 'max:20'],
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
        ]);

        // Caso o utilizador escreva "1212-03-01" no campo ano, extrai o inteiro para `year` e guarda a data completa em `date`
        if (preg_match('/^(\d{3,4})(-\d{2}-\d{2})$/', trim($validated['year']), $matches)) {
            $validated['date'] = $validated['date'] ?: trim($validated['year']);
            $validated['year'] = (int) $matches[1];
        } else {
            $validated['year'] = (int) preg_replace('/\D/', '', $validated['year']) ?: null;
        }

        return $validated;
    }
}
