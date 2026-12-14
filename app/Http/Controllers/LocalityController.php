<?php

namespace App\Http\Controllers;

use App\Models\Locality;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LocalityController extends Controller
{
    private function authorizeEditor(): void
    {
        $role = strtolower(trim((string) Auth::user()?->role));
        abort_if(!in_array($role, ['editor', 'admin'], true), 403);
    }

    public function create(): View
    {
        $this->authorizeEditor();

        return view('cruds.crud_localities');
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorizeEditor();

        $dados = $this->validateLocality($request);
        $locality = Locality::create($dados);

        return redirect()
            ->route('editor.page', ['locality_id' => $locality->id])
            ->with('status', 'Localidade adicionada com sucesso.');
    }

    public function edit(Locality $locality): View
    {
        $this->authorizeEditor();

        return view('cruds.crud_localities', [
            'locality' => $locality,
        ]);
    }

    public function update(Request $request, Locality $locality): RedirectResponse
    {
        $this->authorizeEditor();

        $dados = $this->validateLocality($request);
        $locality->update($dados);

        return redirect()
            ->route('editor.page', ['locality_id' => $locality->id])
            ->with('status', 'Localidade atualizada com sucesso.');
    }

    public function destroy(Locality $locality): RedirectResponse
    {
        $this->authorizeEditor();

        $locality->delete();

        return redirect()
            ->route('editor.page')
            ->with('status', 'Localidade removida com sucesso.');
    }

    private function validateLocality(Request $request): array
    {
        $validated = $request->validate([
            'name'             => ['required', 'string', 'max:255'],
            'current_municipality'     => ['nullable', 'string', 'max:255'],
            'current_district' => ['required', 'string', 'max:255'],
            'lat'              => ['required', 'numeric', 'between:-90,90'],
            'lon'              => ['required', 'numeric', 'between:-180,180'],
        ]);

        return [
            'locality'         => $validated['name'],
            'current_municipality'     => $validated['current_municipality'] ?: $validated['name'],
            'current_district' => $validated['current_district'],
            'latitude'         => $validated['lat'],
            'longitude'        => $validated['lon'],
        ];
    }

    public function delete(Locality $locality): View
    {
        $this->authorizeEditor();

        return view('cruds.crud_localities', [
            'locality' => $locality,
            'isDelete' => true,
        ]);
    }
}
