<?php

namespace App\Http\Controllers;

use App\Models\Issuer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class IssuerController extends Controller
{
    private function authorizeEditor(): void
    {
        $role = strtolower(trim((string) Auth::user()?->role));
        abort_if(!in_array($role, ['editor', 'admin'], true), 403);
    }

    public function create(): View
    {
        $this->authorizeEditor();

        return view('cruds.crud_issuers');
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorizeEditor();

        $dados = $this->validateIssuer($request);
        $issuer = Issuer::create($dados);

        return redirect()
            ->route('editor.page', ['issuer_id' => $issuer->id])
            ->with('status', 'Emissor adicionado com sucesso.');
    }

    public function edit(Issuer $issuer): View
    {
        $this->authorizeEditor();

        return view('cruds.crud_issuers', [
            'issuer' => $issuer,
        ]);
    }

    public function update(Request $request, Issuer $issuer): RedirectResponse
    {
        $this->authorizeEditor();

        $dados = $this->validateIssuer($request);
        $issuer->update($dados);

        return redirect()
            ->route('editor.page', ['issuer_id' => $issuer->id])
            ->with('status', 'Emissor atualizado com sucesso.');
    }

    public function destroy(Issuer $issuer): RedirectResponse
    {
        $this->authorizeEditor();

        $issuer->delete();

        return redirect()
            ->route('editor.page')
            ->with('status', 'Emissor removido com sucesso.');
    }

    private function validateIssuer(Request $request): array
    {
        $validated = $request->validate([
            'issuer'      => ['required', 'string', 'max:255'],
            'issuer_type' => ['required', 'in:Condes de Portucale,Reis de Portugal,Nobreza,Clero,Ordens Militares'],
        ]);

        return [
            'name' => $validated['issuer'],
            'type' => $validated['issuer_type'],
        ];
    }

    public function delete(Issuer $issuer): View
    {
        $this->authorizeEditor();

        return view('cruds.crud_issuers', [
            'issuer'   => $issuer,
            'isDelete' => true,
        ]);
    }
}
