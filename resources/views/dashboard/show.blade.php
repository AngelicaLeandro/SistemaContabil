@extends('layouts.app')

@section('title', 'Dashboard Fiscal — ' . $empresa->razao_social)

@section('content')
<div class="fade-in space-y-6">
    <!-- HEADER DA EMPRESA -->
    <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 flex flex-col lg:flex-row lg:items-center justify-between gap-4 border-l-4 border-l-sercon-blue">
        <div class="min-w-0">
            <div class="flex flex-wrap items-center gap-2">
                <h1 class="text-xl sm:text-2xl font-bold text-sercon-blue break-words">{{ $empresa->razao_social }}</h1>
                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-sercon-blue/10 text-sercon-blue border border-sercon-blue/20">
                    {{ $empresa->regime_atual_label }}
                </span>
            </div>
            <p class="text-xs sm:text-sm text-sercon-charcoal mt-1">
                CNPJ: <strong>{{ $empresa->cnpj }}</strong> • IE: {{ $empresa->ie ?: 'Não informada' }} • UF: {{ $empresa->uf?->sigla ?? '—' }}
            </p>
        </div>
        <div class="flex flex-wrap gap-2 shrink-0">
            <button type="button" data-open-company-modal
                    class="px-3.5 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-sercon-charcoal text-xs font-semibold transition-colors cursor-pointer">
                ⇄ Trocar Empresa
            </button>
            <a href="{{ route('empresas.edit', $empresa) }}"
               class="px-3.5 py-2 rounded-lg bg-white hover:bg-slate-50 text-sercon-blue border border-sercon-blue text-xs font-semibold transition-colors">
                Perfil da Empresa
            </a>
        </div>
    </section>

    <!-- AVISO DE DADOS FICTÍCIOS -->
    <div class="bg-amber-50 border border-amber-200 border-l-4 border-l-amber-500 rounded-xl px-4 py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs text-amber-900">
        <div>
            <strong class="uppercase tracking-wider">Visualização Demonstrativa:</strong>
            Os indicadores e análises abaixo usam <strong>dados fictícios</strong>. A importação de XML e o motor de cálculo DAE 058-2 serão integrados na próxima etapa.
        </div>
        <a href="{{ route('empresas.edit', ['empresa' => $empresa, 'tab' => 'tributacao']) }}"
           class="font-bold text-amber-800 hover:underline whitespace-nowrap shrink-0">
            Ver histórico tributário real →
        </a>
    </div>

    <!-- KPI CARDS -->
    <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 border-t-4 border-t-sercon-blue">
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">DAE Estimado no Mês</p>
            <p class="text-2xl font-extrabold text-sercon-blue mt-1.5">
                R$ {{ number_format($kpis['dae_mes'], 3, ',', '.') }}
            </p>
            <p class="text-[11px] text-slate-400 mt-1">Valor demonstrativo (3 casas)</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 border-t-4 border-t-slate-400">
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Notas Analisadas</p>
            <p class="text-2xl font-extrabold text-sercon-charcoal mt-1.5">
                {{ $kpis['notas'] }}
            </p>
            <p class="text-[11px] text-slate-400 mt-1">Competência 12/2026</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 border-t-4 border-t-amber-500">
            <p class="text-[11px] font-bold uppercase tracking-wider text-amber-700">Pendências Fiscais</p>
            <p class="text-2xl font-extrabold text-amber-600 mt-1.5">
                {{ $kpis['pendencias'] }}
            </p>
            <p class="text-[11px] text-slate-400 mt-1">Itens aguardando classificação</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 border-t-4 border-t-sercon-red">
            <p class="text-[11px] font-bold uppercase tracking-wider text-sercon-red">Devoluções (SEFAZ)</p>
            <p class="text-2xl font-extrabold text-sercon-red mt-1.5">
                {{ $kpis['devolucoes'] }}
            </p>
            <p class="text-[11px] text-slate-400 mt-1">Notas com alerta de abatimento</p>
        </div>
    </section>

    <!-- HISTÓRICO DE CÁLCULOS FISCAIS (MOCK) -->
    <section class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-4 sm:p-5 border-b border-slate-200 bg-slate-50/70 space-y-3">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <h2 class="text-base font-bold text-sercon-charcoal">Histórico de Cálculos Fiscais</h2>
                    <p class="text-xs text-slate-500">Clique em uma linha para abrir o resumo demonstrativo da análise.</p>
                </div>
            </div>

            <form method="GET" action="{{ route('dashboard.show', $empresa) }}" class="grid grid-cols-1 sm:grid-cols-3 lg:grid-cols-4 gap-2.5 text-xs">
                <select name="competencia" onchange="this.form.submit()"
                        class="px-3 py-2 rounded-lg border border-slate-300 bg-white outline-none focus:border-sercon-blue">
                    <option value="Todas" @selected($filtros['competencia'] === 'Todas')>Competência: Todas</option>
                    @foreach ($competencias as $comp)
                        <option value="{{ $comp }}" @selected($filtros['competencia'] === $comp)>{{ $comp }}</option>
                    @endforeach
                </select>

                <select name="finalidade" onchange="this.form.submit()"
                        class="px-3 py-2 rounded-lg border border-slate-300 bg-white outline-none focus:border-sercon-blue">
                    <option value="Todas" @selected($filtros['finalidade'] === 'Todas')>Finalidade: Todas</option>
                    <option value="Revenda" @selected($filtros['finalidade'] === 'Revenda')>Revenda</option>
                    <option value="Uso e Consumo" @selected($filtros['finalidade'] === 'Uso e Consumo')>Uso e Consumo</option>
                    <option value="Ativo Imobilizado" @selected($filtros['finalidade'] === 'Ativo Imobilizado')>Ativo Imobilizado</option>
                </select>

                <select name="status" onchange="this.form.submit()"
                        class="px-3 py-2 rounded-lg border border-slate-300 bg-white outline-none focus:border-sercon-blue">
                    <option value="Todos" @selected($filtros['status'] === 'Todos')>Status: Todos</option>
                    <option value="Concluída" @selected($filtros['status'] === 'Concluída')>Concluída</option>
                    <option value="Pendente" @selected($filtros['status'] === 'Pendente')>Pendente</option>
                    <option value="Com Devolução" @selected($filtros['status'] === 'Com Devolução')>Com Devolução</option>
                </select>

                @if ($filtros['competencia'] !== 'Todas' || $filtros['finalidade'] !== 'Todas' || $filtros['status'] !== 'Todos')
                    <a href="{{ route('dashboard.show', $empresa) }}"
                       class="px-3 py-2 rounded-lg bg-slate-200 hover:bg-slate-300 text-sercon-charcoal font-semibold text-center transition-colors">
                        Limpar filtros
                    </a>
                @endif
            </form>
        </div>

        @if (empty($analises))
            <div class="p-8 text-center text-sm text-slate-500">
                Nenhuma análise encontrada para os filtros selecionados.
            </div>
        @else
            <!-- DESKTOP TABLE -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-100 text-sercon-charcoal text-xs uppercase tracking-wider">
                        <tr>
                            <th class="px-4 py-3">Data</th>
                            <th class="px-4 py-3">Fornecedor</th>
                            <th class="px-4 py-3">Nota</th>
                            <th class="px-4 py-3">Finalidade</th>
                            <th class="px-4 py-3 text-right">Último DAE</th>
                            <th class="px-4 py-3 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($analises as $analise)
                            @php
                                $badgeClass = match ($analise['status']) {
                                    'Concluída' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                    'Pendente' => 'bg-amber-50 text-amber-700 border-amber-200',
                                    'Com Devolução' => 'bg-red-50 text-sercon-red border-red-200',
                                    default => 'bg-slate-100 text-slate-700 border-slate-200',
                                };
                                $finLabel = $analise['finalidade'] . ($analise['sub_finalidade'] ? " ({$analise['sub_finalidade']})" : '');
                            @endphp
                            <tr data-open-mock-note
                                data-nota="{{ $analise['nota'] }}"
                                data-fornecedor="{{ $analise['fornecedor'] }}"
                                data-data="{{ $analise['data'] }}"
                                data-competencia="{{ $analise['competencia'] }}"
                                data-finalidade="{{ $finLabel }}"
                                data-status="{{ $analise['status'] }}"
                                data-regra="{{ $analise['resumo_regra'] }}"
                                data-total="R$ {{ number_format($analise['total_nota'], 2, ',', '.') }}"
                                data-primeiro="R$ {{ number_format($analise['primeiro_calculo'], 3, ',', '.') }}"
                                data-ultimo="R$ {{ number_format($analise['ultimo_calculo'], 3, ',', '.') }}"
                                data-itens="{{ $analise['itens_count'] }} {{ $analise['itens_count'] === 1 ? 'item' : 'itens' }}"
                                class="cursor-pointer hover:bg-sercon-blue/5 transition-colors group">
                                <td class="px-4 py-3.5 whitespace-nowrap text-xs font-medium text-slate-600">{{ $analise['data'] }}</td>
                                <td class="px-4 py-3.5 font-medium text-sercon-charcoal group-hover:text-sercon-blue">{{ $analise['fornecedor'] }}</td>
                                <td class="px-4 py-3.5 whitespace-nowrap text-xs font-bold text-sercon-charcoal group-hover:text-sercon-blue">{{ $analise['nota'] }}</td>
                                <td class="px-4 py-3.5 whitespace-nowrap text-xs text-slate-600">{{ $finLabel }}</td>
                                <td class="px-4 py-3.5 whitespace-nowrap text-xs font-bold text-sercon-blue text-right">
                                    R$ {{ number_format($analise['ultimo_calculo'], 3, ',', '.') }}
                                </td>
                                <td class="px-4 py-3.5 whitespace-nowrap text-center">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold border {{ $badgeClass }}">
                                        {{ $analise['status'] }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- MOBILE CARDS -->
            <div class="md:hidden divide-y divide-slate-100">
                @foreach ($analises as $analise)
                    @php
                        $badgeClass = match ($analise['status']) {
                            'Concluída' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                            'Pendente' => 'bg-amber-50 text-amber-700 border-amber-200',
                            'Com Devolução' => 'bg-red-50 text-sercon-red border-red-200',
                            default => 'bg-slate-100 text-slate-700 border-slate-200',
                        };
                        $finLabel = $analise['finalidade'] . ($analise['sub_finalidade'] ? " ({$analise['sub_finalidade']})" : '');
                    @endphp
                    <button type="button"
                            data-open-mock-note
                            data-nota="{{ $analise['nota'] }}"
                            data-fornecedor="{{ $analise['fornecedor'] }}"
                            data-data="{{ $analise['data'] }}"
                            data-competencia="{{ $analise['competencia'] }}"
                            data-finalidade="{{ $finLabel }}"
                            data-status="{{ $analise['status'] }}"
                            data-regra="{{ $analise['resumo_regra'] }}"
                            data-total="R$ {{ number_format($analise['total_nota'], 2, ',', '.') }}"
                            data-primeiro="R$ {{ number_format($analise['primeiro_calculo'], 3, ',', '.') }}"
                            data-ultimo="R$ {{ number_format($analise['ultimo_calculo'], 3, ',', '.') }}"
                            data-itens="{{ $analise['itens_count'] }} {{ $analise['itens_count'] === 1 ? 'item' : 'itens' }}"
                            class="w-full text-left p-4 hover:bg-sercon-blue/5 transition-colors space-y-2 cursor-pointer">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <p class="text-xs font-bold text-sercon-blue">{{ $analise['nota'] }} • {{ $analise['data'] }}</p>
                                <p class="font-semibold text-sm text-sercon-charcoal mt-0.5">{{ $analise['fornecedor'] }}</p>
                            </div>
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold border shrink-0 {{ $badgeClass }}">
                                {{ $analise['status'] }}
                            </span>
                        </div>
                        <div class="flex items-center justify-between text-xs text-slate-600">
                            <span>{{ $finLabel }}</span>
                            <strong class="text-sercon-blue">R$ {{ number_format($analise['ultimo_calculo'], 3, ',', '.') }}</strong>
                        </div>
                    </button>
                @endforeach
            </div>
        @endif
    </section>
</div>
@endsection

@push('modals')
    <!-- MODAL: PREVIEW DA ANÁLISE (DADOS FICTÍCIOS) -->
    <div id="mock-note-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-900/65 backdrop-blur-sm">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-xl max-h-[90vh] flex flex-col overflow-hidden fade-in border border-slate-200">
            <div class="bg-sercon-blue px-5 py-4 flex items-center justify-between text-white shrink-0">
                <div>
                    <h3 id="mock-note-title" class="text-base sm:text-lg font-bold">NF-e</h3>
                    <p id="mock-note-fornecedor" class="text-xs text-white/80">—</p>
                </div>
                <button type="button" data-close-mock-note class="p-1.5 rounded-lg hover:bg-white/15 cursor-pointer" aria-label="Fechar modal">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <div class="p-5 overflow-y-auto space-y-4 text-sm">
                <div class="grid grid-cols-2 gap-3 text-xs">
                    <div class="bg-slate-50 rounded-xl p-3 border border-slate-200">
                        <span class="text-slate-500 block">1º Cálculo (imutável)</span>
                        <strong id="mock-note-primeiro" class="text-base text-sercon-charcoal">—</strong>
                    </div>
                    <div class="bg-sercon-blue/5 rounded-xl p-3 border border-sercon-blue/25">
                        <span class="text-sercon-blue font-semibold block">Último Cálculo (DAE)</span>
                        <strong id="mock-note-ultimo" class="text-base text-sercon-blue">—</strong>
                    </div>
                </div>

                <dl class="rounded-xl bg-slate-50 border border-slate-200 p-4 space-y-2 text-xs">
                    <div class="flex justify-between gap-2"><dt class="text-slate-500">Emissão / Competência</dt><dd><strong id="mock-note-data">—</strong> (<span id="mock-note-competencia">—</span>)</dd></div>
                    <div class="flex justify-between gap-2"><dt class="text-slate-500">Finalidade</dt><dd><strong id="mock-note-finalidade">—</strong></dd></div>
                    <div class="flex justify-between gap-2"><dt class="text-slate-500">Valor da Nota</dt><dd><strong id="mock-note-total">—</strong> (<span id="mock-note-itens">—</span>)</dd></div>
                    <div class="flex justify-between gap-2"><dt class="text-slate-500">Status</dt><dd><strong id="mock-note-status">—</strong></dd></div>
                    <div class="pt-2 border-t border-slate-200">
                        <dt class="text-slate-500 mb-0.5">Regra principal</dt>
                        <dd><strong id="mock-note-regra">—</strong></dd>
                    </div>
                </dl>

                <p class="text-[11px] text-slate-500 bg-amber-50 border border-amber-200 rounded-lg px-3 py-2">
                    Prévia com dados fictícios. A tela completa da nota fiscal (com memória de cálculo por item, edição de finalidade e abatimento de devoluções) faz parte da próxima etapa.
                </p>
            </div>

            <div class="bg-slate-50 px-5 py-3 border-t border-slate-200 flex justify-end shrink-0">
                <button type="button" data-close-mock-note
                        class="px-4 py-2 rounded-lg bg-slate-200 hover:bg-slate-300 text-slate-800 text-xs font-semibold cursor-pointer">
                    Fechar
                </button>
            </div>
        </div>
    </div>
@endpush
