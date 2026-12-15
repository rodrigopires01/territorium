<?php

namespace App\Http\Controllers;

use App\Models\Download;
use App\Models\Foral;
use App\Models\Issuer;
use App\Models\Locality;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class UserController extends Controller
{
    public function edit()
    {
        return view('auth.profile', [
            'user' => Auth::user(),
        ]);
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $dados = $request->validate([
            'firstname' => ['required', 'string', 'max:255'],
            'lastname' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
        ]);

        $user->update($dados);

        return redirect()->route('user.page')->with('status', 'Perfil atualizado com sucesso.');
    }

    public function adminPage(): View
    {
        abort_if(!Auth::check() || Auth::user()->role !== 'admin', 403);

        // 1. Métricas globais
        $totalUsers = User::count();
        $totalEditors = User::where('role', 'editor')->count();
        $totalEdicoes = Foral::count()
            + Foral::whereNotNull('edited_user_id')->count()
            + Issuer::count()
            + Locality::count();
        $totalDownloads = Download::count();

        // 2. Lista de utilizadores para gestão de permissões
        $users = User::orderBy('firstname')->orderBy('lastname')->get();

        // 3. Histórico Global de Edições (Forais, Emissores e Localidades)
        $foraisFeed = Foral::with(['localities', 'createdUser', 'editedUser'])
            ->latest('updated_at')
            ->take(10)
            ->get()
            ->map(function (Foral $foral) {
                $foiEditado = $foral->edited_user_id !== null
                    || ($foral->updated_at && $foral->created_at && $foral->updated_at->gt($foral->created_at));

                $acao = $foiEditado ? 'Editou' : 'Criou';
                $autorObj = $foiEditado ? ($foral->editedUser ?? $foral->createdUser) : $foral->createdUser;
                $nomesLocais = $foral->localities->pluck('locality')->filter()->implode(', ');
                $nomeLocal = $nomesLocais !== '' ? $nomesLocais : ($foral->title ?: "Foral #{$foral->id}");
                $ano = $foral->year ? " -- {$foral->year}" : '';

                return [
                    'titulo'    => "{$acao} Foral de {$nomeLocal}{$ano}",
                    'autor'     => $this->formatAuthor($autorObj),
                    'data'      => $foral->updated_at?->format('d/m/Y H:i') ?? '—',
                    'timestamp' => $foral->updated_at?->timestamp ?? 0,
                ];
            });

        $issuersFeed = Issuer::latest('updated_at')
            ->take(5)
            ->get()
            ->map(function (Issuer $issuer) {
                $foiEditado = $issuer->updated_at && $issuer->created_at && $issuer->updated_at->gt($issuer->created_at);
                $acao = $foiEditado ? 'Editou' : 'Criou';

                return [
                    'titulo'    => "{$acao} Emissor: {$issuer->name}",
                    'autor'     => 'Equipa Editorial',
                    'data'      => $issuer->updated_at?->format('d/m/Y H:i') ?? '—',
                    'timestamp' => $issuer->updated_at?->timestamp ?? 0,
                ];
            });

        $localitiesFeed = Locality::latest('updated_at')
            ->take(5)
            ->get()
            ->map(function (Locality $loc) {
                $foiEditado = $loc->updated_at && $loc->created_at && $loc->updated_at->gt($loc->created_at);
                $acao = $foiEditado ? 'Editou' : 'Criou';

                return [
                    'titulo'    => "{$acao} Localidade: {$loc->locality}",
                    'autor'     => 'Equipa Editorial',
                    'data'      => $loc->updated_at?->format('d/m/Y H:i') ?? '—',
                    'timestamp' => $loc->updated_at?->timestamp ?? 0,
                ];
            });

        $historicoEdicoes = $foraisFeed
            ->concat($issuersFeed)
            ->concat($localitiesFeed)
            ->sortByDesc('timestamp')
            ->take(10)
            ->values();

        // 4. Histórico Global de Downloads (tabela history)
        $historicoDownloads = Download::with('user')
            ->latest('created_at')
            ->take(10)
            ->get()
            ->map(function (Download $dl) {
                $prefixo = $dl->resource_type === 'image_hd' ? 'Mapa' : 'Dados CSV';
                $filtros = $this->formatFilters($dl->search_filters);
                $titulo = $filtros ? "{$prefixo} - {$filtros}" : "{$prefixo} - Exportação Geral";

                $utilizador = $dl->user
                    ? trim("{$dl->user->firstname} {$dl->user->lastname}") . " ({$dl->user->email})"
                    : "Utilizador removido (IP: {$dl->ip_address})";

                return [
                    'titulo'     => $titulo,
                    'utilizador' => $utilizador,
                    'data'       => $dl->created_at?->format('d/m/Y H:i') ?? '—',
                ];
            });

        return view('users.admin_page', compact(
            'totalUsers',
            'totalEditors',
            'totalEdicoes',
            'totalDownloads',
            'users',
            'historicoEdicoes',
            'historicoDownloads'
        ));
    }

    public function updateRole(Request $request, User $user): RedirectResponse
    {
        abort_if(!Auth::check() || Auth::user()->role !== 'admin', 403);

        $dados = $request->validate([
            'role' => ['required', 'in:admin,editor,researcher'],
        ]);

        if ($user->id === Auth::id() && $dados['role'] !== 'admin') {
            return redirect()
                ->route('admin.page')
                ->with('status', 'Não podes remover o teu próprio perfil de Administrador.');
        }

        $user->update(['role' => $dados['role']]);

        $nome = trim("{$user->firstname} {$user->lastname}");

        return redirect()
            ->route('admin.page')
            ->with('status', "Permissão de {$nome} atualizada com sucesso.");
    }

    private function formatAuthor(?User $user): string
    {
        if (!$user) {
            return 'Sistema';
        }

        $roleLabel = match ($user->role) {
            'admin'  => 'Admin',
            'editor' => 'Editor',
            default  => 'Investigador',
        };

        return trim("{$user->firstname} {$user->lastname}") . " ({$roleLabel})";
    }

    private function formatFilters(?array $filters): string
    {
        if (empty($filters)) {
            return '';
        }

        $parts = [];
        foreach ($filters as $chave => $valor) {
            if (is_array($valor)) {
                $valor = implode(', ', array_filter($valor));
            }
            if ($valor !== null && $valor !== '') {
                $parts[] = ucfirst((string) $chave) . ': ' . $valor;
            }
        }

        return implode(' | ', $parts);
    }

    public function userPage(): View
    {
        $userId = Auth::id();

        $totalDownloads = Download::where('user_id', $userId)->count();
        $totalMapas = Download::where('user_id', $userId)
            ->where('resource_type', 'image_hd')
            ->count();
        $totalDados = Download::where('user_id', $userId)
            ->where('resource_type', 'dataset_csv')
            ->count();

        $historico = Download::where('user_id', $userId)
            ->latest('created_at')
            ->take(15)
            ->get()
            ->map(function (Download $dl) {
                $tipo = $dl->resource_type === 'image_hd'
                    ? 'Prancha Cartográfica (PNG)'
                    : 'Dados do Mapa (CSV)';

                $filtro = $this->formatFilters($dl->search_filters) ?: 'Exportação Geral';

                return [
                    'data'   => $dl->created_at?->format('d/m/Y') ?? '—',
                    'tipo'   => $tipo,
                    'filtro' => $filtro,
                    'url'    => route('create_map'),
                ];
            });

        return view('users.user_page', compact(
            'totalDownloads',
            'totalMapas',
            'totalDados',
            'historico'
        ));
    }
}
