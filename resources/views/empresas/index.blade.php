@extends('layouts.app')

@section('title', 'Empresas Cadastradas')

@section('content')
<div class="fade-in space-y-6">
    <!-- HEADER -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <a href="{{ route('hub.index') }}" class="text-xs font-semibold text-sercon-blue hover:underline mb-1 inline-block">
                ← Voltar para a Central
            </a>
            <h1 class="text-2xl sm:text-3xl font-bold text-sercon-blue">Empresas Cadastradas</h1>
            <p class="text-sm text-sercon-charcoal mt-0.5">
                Consulte, filtre e gerencie as empresas destinatárias e seus regimes tributários.
            </p>
        </div>
        <a href="{{ route('empresas.create') }}"
           class="w-full sm:w-auto inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-sercon-blue hover:bg-sercon-blue-dark text-white text-sm font-semibold shadow-sm transition-colors shrink-0">
            + Nova Empresa
        </a>
    </div>

    <!-- FILTERS -->
    <form method="GET" action="{{ route('empresas.index') }}"
          class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4 sm:p-5">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-3">
            <div class="md:col-span-5">
                <label for="filtro-q" class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1">
                    Pesquisar
                </label>
                <input id="filtro-q" name="q" type="text" value="{{ $filtros['q'] }}"
                       placeholder="Razão Social, CNPJ ou UF..."
                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white text-sm focus:border-sercon-blue focus:ring-2 focus:ring-sercon-blue/20 outline-none" />
            </div>

            <div class="md:col-span-3">
                <label for="filtro-regime" class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1">
                    Regime Vigente
                </label>
                <select id="filtro-regime" name="id_regime"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white text-sm focus:border-sercon-blue focus:ring-2 focus:ring-sercon-blue/20 outline-none">
                    <option value="">Todos os regimes</option>
                    @foreach ($regimes as $regime)
                        <option value="{{ $regime->id_regime }}" @selected((string) $filtros['id_regime'] === (string) $regime->id_regime)>
                            {{ $regime->descricao }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-2">
                <label for="filtro-uf" class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1">
                    UF
                </label>
                <select id="filtro-uf" name="id_uf"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white text-sm focus:border-sercon-blue focus:ring-2 focus:ring-sercon-blue/20 outline-none">
                    <option value="">Todas</option>
                    @foreach ($ufs as $uf)
                        <option value="{{ $uf->id_uf }}" @selected((string) $filtros['id_uf'] === (string) $uf->id_uf)>
                            {{ $uf->sigla }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-2 flex items-end gap-2">
                <button type="submit"
                        class="flex-1 px-4 py-2.5 rounded-xl bg-sercon-blue hover:bg-sercon-blue-dark text-white text-sm font-semibold transition-colors cursor-pointer">
                    Filtrar
                </button>
                @if ($filtros['q'] !== '' || !empty($filtros['id_uf']) || !empty($filtros['id_regime']))
                    <a href="{{ route('empresas.index') }}"
                       class="px-3 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-sercon-charcoal text-sm font-semibold transition-colors"
                       title="Limpar filtros">
                        Limpar
                    </a>
                @endif
            </div>
        </div>
    </form>

    <!-- RESULTS -->
    @if ($empresas->isEmpty())
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-8 text-center">
            <h2 class="text-base font-bold text-sercon-charcoal">Nenhuma empresa encontrada</h2>
            <p class="text-sm text-slate-500 mt-1">
                @if ($filtros['q'] !== '' || !empty($filtros['id_uf']) || !empty($filtros['id_regime']))
                    Ajuste os critérios de pesquisa ou limpe os filtros para visualizar todas as empresas.
                @else
                    Cadastre a primeira empresa clicando no botão "+ Nova Empresa".
                @endif
            </p>
        </div>
    @else
        <!-- DESKTOP TABLE -->
        <div class="hidden md:block bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-100 text-sercon-charcoal text-xs uppercase tracking-wider">
                        <tr>
                            <th class="px-5 py-3.5">Razão Social</th>
                            <th class="px-4 py-3.5">CNPJ</th>
                            <th class="px-4 py-3.5 text-center">UF</th>
                            <th class="px-4 py-3.5">Regime Vigente</th>
                            <th class="px-5 py-3.5 text-right">Ações</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($empresas as $empresa)
                            <tr class="hover:bg-sercon-blue/5 transition-colors">
                                <td class="px-5 py-4">
                                    <div class="font-bold text-sercon-charcoal">{{ $empresa->razao_social }}</div>
                                    <div class="text-xs text-slate-500">IE: {{ $empresa->ie ?: 'Não informada' }}</div>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap text-xs font-mono text-slate-700">
                                    {{ $empresa->cnpj }}
                                </td>
                                <td class="px-4 py-4 text-center">
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-sercon-blue/10 text-sercon-blue">
                                        {{ $empresa->uf?->sigla ?? '—' }}
                                    </span>
                                </td>
                                <td class="px-4 py-4 text-xs font-medium text-sercon-charcoal">
                                    {{ $empresa->regime_atual_label }}
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <form method="POST" action="{{ route('empresas.selecionar', $empresa) }}" class="m-0">
                                            @csrf
                                            <button type="submit"
                                                    class="px-3 py-1.5 rounded-lg bg-sercon-blue hover:bg-sercon-blue-dark text-white text-xs font-semibold transition-colors cursor-pointer">
                                                Dashboard
                                            </button>
                                        </form>
                                        <a href="{{ route('empresas.edit', $empresa) }}"
                                           class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-sercon-charcoal text-xs font-semibold transition-colors">
                                            Editar
                                        </a>
                                        <a href="{{ route('empresas.confirm-delete', $empresa) }}"
                                           class="px-3 py-1.5 rounded-lg bg-red-50 hover:bg-sercon-red text-sercon-red hover:text-white border border-red-200 text-xs font-semibold transition-colors">
                                            Excluir
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- MOBILE CARDS -->
        <div class="md:hidden space-y-3">
            @foreach ($empresas as $empresa)
                <article class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4 space-y-3">
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <h2 class="font-bold text-sercon-charcoal text-base leading-snug">{{ $empresa->razao_social }}</h2>
                            <p class="text-xs font-mono text-slate-600 mt-0.5">{{ $empresa->cnpj }}</p>
                        </div>
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-sercon-blue/10 text-sercon-blue shrink-0">
                            {{ $empresa->uf?->sigla ?? '—' }}
                        </span>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-2 text-xs text-slate-600 pt-2 border-t border-slate-100">
                        <span><strong>IE:</strong> {{ $empresa->ie ?: 'Não informada' }}</span>
                        <span class="font-semibold text-sercon-charcoal">{{ $empresa->regime_atual_label }}</span>
                    </div>

                    <div class="grid grid-cols-3 gap-2 pt-1">
                        <form method="POST" action="{{ route('empresas.selecionar', $empresa) }}" class="m-0">
                            @csrf
                            <button type="submit"
                                    class="w-full py-2 rounded-lg bg-sercon-blue text-white text-xs font-semibold text-center cursor-pointer">
                                Dashboard
                            </button>
                        </form>
                        <a href="{{ route('empresas.edit', $empresa) }}"
                           class="py-2 rounded-lg bg-slate-100 text-sercon-charcoal text-xs font-semibold text-center">
                            Editar
                        </a>
                        <a href="{{ route('empresas.confirm-delete', $empresa) }}"
                           class="py-2 rounded-lg bg-red-50 text-sercon-red border border-red-200 text-xs font-semibold text-center">
                            Excluir
                        </a>
                    </div>
                </article>
            @endforeach
        </div>

        @if ($empresas->hasPages())
            <div class="pt-2">
                {{ $empresas->links() }}
            </div>
        @endif
    @endif
</div>
@endsection
