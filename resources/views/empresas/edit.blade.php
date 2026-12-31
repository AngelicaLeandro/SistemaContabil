@extends('layouts.app')

@section('title', 'Perfil e Edição — ' . $empresa->razao_social)

@php
    $hasTribError = $errors->has('id_regime') || $errors->has('id_enquadramento') || $errors->has('data_inicio') || $errors->has('data_fim');
    $initialTab = $hasTribError ? 'tributacao' : request()->query('tab', 'dados');
    if (!in_array($initialTab, ['dados', 'tributacao'], true)) {
        $initialTab = 'dados';
    }
@endphp

@section('content')
<div class="fade-in space-y-6">
    <!-- COMPANY HEADER -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 flex flex-col lg:flex-row lg:items-center justify-between gap-4 border-l-4 border-l-sercon-blue">
        <div class="min-w-0">
            <a href="{{ route('dashboard.show', $empresa) }}" class="text-xs font-semibold text-sercon-blue hover:underline mb-1 inline-block">
                ← Voltar ao Dashboard de {{ $empresa->razao_social }}
            </a>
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
            <a href="{{ route('dashboard.show', $empresa) }}"
               class="px-3.5 py-2 rounded-lg bg-sercon-blue hover:bg-sercon-blue-dark text-white text-xs font-semibold transition-colors">
                Ver Dashboard
            </a>
            <a href="{{ route('empresas.index') }}"
               class="px-3.5 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-sercon-charcoal text-xs font-semibold transition-colors">
                Lista de Empresas
            </a>
        </div>
    </div>

    <!-- TABS CONTAINER -->
    <div data-tab-group data-initial-tab="{{ $initialTab }}" class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-4 sm:px-6 pt-3 border-b border-slate-200 bg-slate-50 flex flex-wrap gap-1">
            <button type="button" data-tab-target="dados"
                    class="px-4 py-2.5 text-xs sm:text-sm font-bold border-b-2 border-transparent text-slate-500 rounded-t-lg transition-colors cursor-pointer">
                Dados Cadastrais
            </button>
            <button type="button" data-tab-target="tributacao"
                    class="px-4 py-2.5 text-xs sm:text-sm font-bold border-b-2 border-transparent text-slate-500 rounded-t-lg transition-colors cursor-pointer">
                Histórico Tributário ({{ $empresa->tributacoes->count() }})
            </button>
        </div>

        <!-- TAB 1: DADOS CADASTRAIS -->
        <div data-tab-panel="dados" class="p-5 sm:p-8 space-y-8">
            <form method="POST" action="{{ route('empresas.update', $empresa) }}" class="space-y-5">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2">
                        <label for="razao_social" class="block text-xs font-bold text-sercon-charcoal mb-1.5">
                            Razão Social <span class="text-sercon-red">*</span>
                        </label>
                        <input id="razao_social" name="razao_social" type="text" required maxlength="180"
                               value="{{ old('razao_social', $empresa->razao_social) }}"
                               class="w-full px-3.5 py-2.5 rounded-xl border @error('razao_social') border-sercon-red @else border-slate-300 @enderror bg-white text-sm focus:border-sercon-blue focus:ring-2 focus:ring-sercon-blue/20 outline-none" />
                        @error('razao_social')
                            <p class="text-xs text-sercon-red mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="cnpj" class="block text-xs font-bold text-sercon-charcoal mb-1.5">
                            CNPJ <span class="text-sercon-red">*</span>
                        </label>
                        <input id="cnpj" name="cnpj" type="text" required maxlength="18" data-mask-cnpj
                               value="{{ old('cnpj', $empresa->cnpj) }}"
                               class="w-full px-3.5 py-2.5 rounded-xl border @error('cnpj') border-sercon-red @else border-slate-300 @enderror bg-white text-sm font-mono focus:border-sercon-blue focus:ring-2 focus:ring-sercon-blue/20 outline-none" />
                        @error('cnpj')
                            <p class="text-xs text-sercon-red mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="ie" class="block text-xs font-bold text-sercon-charcoal mb-1.5">
                            Inscrição Estadual (IE)
                        </label>
                        <input id="ie" name="ie" type="text" maxlength="30"
                               value="{{ old('ie', $empresa->ie) }}"
                               class="w-full px-3.5 py-2.5 rounded-xl border @error('ie') border-sercon-red @else border-slate-300 @enderror bg-white text-sm focus:border-sercon-blue focus:ring-2 focus:ring-sercon-blue/20 outline-none" />
                        @error('ie')
                            <p class="text-xs text-sercon-red mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label for="id_uf" class="block text-xs font-bold text-sercon-charcoal mb-1.5">
                            UF (Estado) <span class="text-sercon-red">*</span>
                        </label>
                        <select id="id_uf" name="id_uf" required
                                class="w-full px-3.5 py-2.5 rounded-xl border @error('id_uf') border-sercon-red @else border-slate-300 @enderror bg-white text-sm focus:border-sercon-blue focus:ring-2 focus:ring-sercon-blue/20 outline-none">
                            @foreach ($ufs as $uf)
                                <option value="{{ $uf->id_uf }}" @selected((string) old('id_uf', $empresa->id_uf) === (string) $uf->id_uf)>
                                    {{ $uf->sigla }} — {{ $uf->nome }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_uf')
                            <p class="text-xs text-sercon-red mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-end gap-3 pt-2">
                    <button type="submit"
                            class="px-6 py-2.5 rounded-xl bg-sercon-blue hover:bg-sercon-blue-dark text-white text-sm font-semibold shadow-sm transition-colors cursor-pointer">
                        Salvar Alterações
                    </button>
                </div>
            </form>

            <!-- DANGER ZONE -->
            <div class="pt-6 border-t border-slate-200">
                <div class="rounded-xl border border-red-200 bg-red-50/60 p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <h3 class="text-sm font-bold text-sercon-red">Excluir Empresa</h3>
                        <p class="text-xs text-slate-600 mt-0.5">
                            A exclusão é definitiva e remove também todos os registros do histórico tributário vinculados.
                        </p>
                    </div>
                    <a href="{{ route('empresas.confirm-delete', $empresa) }}"
                       class="px-4 py-2 rounded-xl bg-white hover:bg-sercon-red text-sercon-red hover:text-white border border-sercon-red text-xs font-bold text-center transition-colors shrink-0">
                        Excluir Empresa
                    </a>
                </div>
            </div>
        </div>

        <!-- TAB 2: HISTÓRICO TRIBUTÁRIO (TRIBUTACAO_EMPRESA) -->
        <div data-tab-panel="tributacao" class="hidden p-5 sm:p-8 space-y-6">
            @if ($hasTribError)
                <div role="alert" class="bg-red-50 border border-red-200 border-l-4 border-l-sercon-red rounded-xl p-4 text-sm text-red-900">
                    <p class="font-bold mb-1">Não foi possível salvar o período tributário:</p>
                    <ul class="list-disc list-inside space-y-0.5 text-xs">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- TIMELINE LIST -->
            <div class="space-y-3">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                    <h2 class="text-base font-bold text-sercon-charcoal">Períodos de Tributação Registrados</h2>
                    <span class="text-xs text-slate-500">Períodos não podem se sobrepor para a mesma empresa.</span>
                </div>

                <div class="space-y-2.5">
                    @foreach ($empresa->tributacoes as $trib)
                        @php
                            $isFuture = $trib->data_inicio && $trib->data_inicio->gt(now()->startOfDay());
                            $isVigente = $trib->isVigente();
                        @endphp
                        <div class="rounded-xl border {{ $isVigente ? 'border-sercon-blue/40 bg-sercon-blue/5' : 'border-slate-200 bg-white' }} p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div class="space-y-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-bold text-sm text-sercon-charcoal">
                                        {{ $trib->regime?->descricao ?? '—' }}
                                        @if ($trib->enquadramento)
                                            — {{ $trib->enquadramento->descricao }}
                                        @endif
                                    </span>
                                    @if ($isVigente)
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-700 border border-emerald-200">Vigente</span>
                                    @elseif ($isFuture)
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-100 text-sercon-blue border border-blue-200">Futuro</span>
                                    @else
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-600 border border-slate-200">Encerrado</span>
                                    @endif
                                </div>
                                <p class="text-xs text-slate-600">
                                    Vigência: <strong>{{ $trib->vigencia_label }}</strong>
                                </p>
                            </div>

                            <div class="flex flex-wrap items-center gap-2 shrink-0">
                                <button type="button"
                                        data-edit-tributacao
                                        data-action="{{ route('empresas.tributacoes.update', [$empresa, $trib]) }}"
                                        data-regime="{{ $trib->id_regime }}"
                                        data-enquadramento="{{ $trib->id_enquadramento }}"
                                        data-inicio="{{ $trib->data_inicio?->toDateString() }}"
                                        data-fim="{{ $trib->data_fim?->toDateString() }}"
                                        class="px-3 py-1.5 rounded-lg bg-white hover:bg-slate-100 border border-slate-300 text-sercon-charcoal text-xs font-semibold transition-colors cursor-pointer">
                                    Editar / Encerrar
                                </button>

                                @if ($empresa->tributacoes->count() > 1)
                                    <form method="POST" action="{{ route('empresas.tributacoes.destroy', [$empresa, $trib]) }}" class="m-0"
                                          onsubmit="return confirm('Deseja remover este período do histórico tributário?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="px-3 py-1.5 rounded-lg bg-red-50 hover:bg-sercon-red text-sercon-red hover:text-white border border-red-200 text-xs font-semibold transition-colors cursor-pointer">
                                            Remover
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- ADD NEW PERIOD FORM -->
            <div class="pt-5 border-t border-slate-200">
                <h3 class="text-base font-bold text-sercon-charcoal mb-3">+ Adicionar Novo Período Tributário</h3>
                <p class="text-xs text-slate-500 mb-4">
                    Dica: se a empresa mudou de regime (ex.: de Simples Nacional para Lucro Presumido), primeiro edite o período atual informando a <strong>Data de Fim</strong>, depois cadastre o novo período com a data seguinte.
                </p>

                <form method="POST" action="{{ route('empresas.tributacoes.store', $empresa) }}"
                      class="rounded-xl bg-slate-50 border border-slate-200 p-4 sm:p-5 space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                        <div>
                            <label for="new-trib-regime" class="block text-xs font-bold text-sercon-charcoal mb-1">
                                Regime <span class="text-sercon-red">*</span>
                            </label>
                            <select id="new-trib-regime" name="id_regime" required
                                    data-regime-toggle
                                    data-enq-wrapper="new-trib-enq-wrapper"
                                    data-enq-field="new-trib-enquadramento"
                                    class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white text-sm focus:border-sercon-blue focus:ring-2 focus:ring-sercon-blue/20 outline-none">
                                @foreach ($regimes as $regime)
                                    <option value="{{ $regime->id_regime }}"
                                            data-simples="{{ $regime->isSimplesNacional() ? '1' : '0' }}"
                                            @selected((string) old('id_regime') === (string) $regime->id_regime)>
                                        {{ $regime->descricao }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div id="new-trib-enq-wrapper">
                            <label for="new-trib-enquadramento" class="block text-xs font-bold text-sercon-charcoal mb-1">
                                Enquadramento <span class="text-sercon-red">*</span>
                            </label>
                            <select id="new-trib-enquadramento" name="id_enquadramento"
                                    class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white text-sm focus:border-sercon-blue focus:ring-2 focus:ring-sercon-blue/20 outline-none">
                                <option value="">Selecione...</option>
                                @foreach ($enquadramentos as $enq)
                                    <option value="{{ $enq->id_enquadramento }}" @selected((string) old('id_enquadramento') === (string) $enq->id_enquadramento)>
                                        {{ $enq->descricao }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="new-trib-inicio" class="block text-xs font-bold text-sercon-charcoal mb-1">
                                Data de Início <span class="text-sercon-red">*</span>
                            </label>
                            <input id="new-trib-inicio" name="data_inicio" type="date" required
                                   value="{{ old('data_inicio') }}"
                                   class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white text-sm focus:border-sercon-blue focus:ring-2 focus:ring-sercon-blue/20 outline-none" />
                        </div>

                        <div>
                            <label for="new-trib-fim" class="block text-xs font-bold text-sercon-charcoal mb-1">
                                Data de Fim
                            </label>
                            <input id="new-trib-fim" name="data_fim" type="date"
                                   value="{{ old('data_fim') }}"
                                   class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white text-sm focus:border-sercon-blue focus:ring-2 focus:ring-sercon-blue/20 outline-none" />
                        </div>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit"
                                class="w-full sm:w-auto px-5 py-2.5 rounded-xl bg-sercon-blue hover:bg-sercon-blue-dark text-white text-sm font-semibold transition-colors cursor-pointer">
                            Adicionar Período
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('modals')
    <!-- MODAL: EDITAR / ENCERRAR PERÍODO TRIBUTÁRIO -->
    <div id="tributacao-edit-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-900/65 backdrop-blur-sm">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg overflow-hidden fade-in border border-slate-200">
            <div class="bg-sercon-blue px-5 py-4 flex items-center justify-between text-white">
                <div>
                    <h3 class="text-base font-bold">Editar Período Tributário</h3>
                    <p class="text-xs text-white/80">Ajuste a vigência ou informe a data de encerramento</p>
                </div>
                <button type="button" data-close-tributacao-modal class="p-1.5 rounded-lg hover:bg-white/15 cursor-pointer" aria-label="Fechar modal">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form id="tributacao-edit-form" method="POST" action="" class="p-5 space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="edit-trib-regime" class="block text-xs font-bold text-sercon-charcoal mb-1">
                        Regime Tributário <span class="text-sercon-red">*</span>
                    </label>
                    <select id="edit-trib-regime" name="id_regime" required
                            data-regime-toggle
                            data-enq-wrapper="edit-trib-enq-wrapper"
                            data-enq-field="edit-trib-enquadramento"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white text-sm focus:border-sercon-blue focus:ring-2 focus:ring-sercon-blue/20 outline-none">
                        @foreach ($regimes as $regime)
                            <option value="{{ $regime->id_regime }}"
                                    data-simples="{{ $regime->isSimplesNacional() ? '1' : '0' }}">
                                {{ $regime->descricao }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div id="edit-trib-enq-wrapper">
                    <label for="edit-trib-enquadramento" class="block text-xs font-bold text-sercon-charcoal mb-1">
                        Enquadramento <span class="text-sercon-red">*</span>
                    </label>
                    <select id="edit-trib-enquadramento" name="id_enquadramento"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white text-sm focus:border-sercon-blue focus:ring-2 focus:ring-sercon-blue/20 outline-none">
                        <option value="">Selecione...</option>
                        @foreach ($enquadramentos as $enq)
                            <option value="{{ $enq->id_enquadramento }}">{{ $enq->descricao }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="edit-trib-inicio" class="block text-xs font-bold text-sercon-charcoal mb-1">
                            Data de Início <span class="text-sercon-red">*</span>
                        </label>
                        <input id="edit-trib-inicio" name="data_inicio" type="date" required
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white text-sm focus:border-sercon-blue focus:ring-2 focus:ring-sercon-blue/20 outline-none" />
                    </div>

                    <div>
                        <label for="edit-trib-fim" class="block text-xs font-bold text-sercon-charcoal mb-1">
                            Data de Fim
                        </label>
                        <input id="edit-trib-fim" name="data_fim" type="date"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white text-sm focus:border-sercon-blue focus:ring-2 focus:ring-sercon-blue/20 outline-none" />
                    </div>
                </div>

                <div class="flex flex-col-reverse sm:flex-row justify-end gap-2 pt-2">
                    <button type="button" data-close-tributacao-modal
                            class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-sercon-charcoal text-xs font-semibold cursor-pointer">
                        Cancelar
                    </button>
                    <button type="submit"
                            class="px-5 py-2 rounded-xl bg-sercon-blue hover:bg-sercon-blue-dark text-white text-xs font-semibold cursor-pointer">
                        Salvar Período
                    </button>
                </div>
            </form>
        </div>
    </div>
@endpush
