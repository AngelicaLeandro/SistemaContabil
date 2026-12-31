@extends('layouts.app')

@section('title', 'Cadastrar Nova Empresa')

@section('content')
<div class="fade-in max-w-3xl mx-auto space-y-6">
    <div>
        <a href="{{ route('empresas.index') }}" class="text-xs font-semibold text-sercon-blue hover:underline mb-1 inline-block">
            ← Voltar para Empresas
        </a>
        <h1 class="text-2xl sm:text-3xl font-bold text-sercon-blue">Cadastrar Nova Empresa</h1>
        <p class="text-sm text-sercon-charcoal mt-1">
            Conforme a modelagem técnica do sistema, o regime tributário é gravado separadamente em <span class="font-mono text-xs bg-slate-100 px-1.5 py-0.5 rounded">TRIBUTACAO_EMPRESA</span> para preservar o histórico por vigência.
        </p>
    </div>

    @if ($errors->any())
        <div role="alert" class="bg-red-50 border border-red-200 border-l-4 border-l-sercon-red rounded-xl p-4 text-sm text-red-900">
            <p class="font-bold mb-1">Verifique os campos destacados antes de continuar:</p>
            <ul class="list-disc list-inside space-y-0.5 text-xs">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('empresas.store') }}" class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 sm:p-8 space-y-6">
        @csrf

        <!-- DADOS CADASTRAIS -->
        <div class="space-y-4">
            <div class="border-b border-slate-200 pb-2">
                <h2 class="text-base font-bold text-sercon-charcoal">1. Dados Cadastrais da Empresa</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="sm:col-span-2">
                    <label for="razao_social" class="block text-xs font-bold text-sercon-charcoal mb-1.5">
                        Razão Social <span class="text-sercon-red">*</span>
                    </label>
                    <input id="razao_social" name="razao_social" type="text" required maxlength="180"
                           value="{{ old('razao_social') }}"
                           placeholder="Ex.: Petrolina Alimentos Ltda"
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
                           value="{{ old('cnpj') }}"
                           placeholder="00.000.000/0000-00"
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
                           value="{{ old('ie') }}"
                           placeholder="Opcional ou Isento"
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
                        <option value="">Selecione a UF...</option>
                        @foreach ($ufs as $uf)
                            <option value="{{ $uf->id_uf }}" @selected((string) old('id_uf') === (string) $uf->id_uf || (old('id_uf') === null && $uf->sigla === 'PE'))>
                                {{ $uf->sigla }} — {{ $uf->nome }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_uf')
                        <p class="text-xs text-sercon-red mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- TRIBUTAÇÃO INICIAL -->
        <div class="space-y-4">
            <div class="border-b border-slate-200 pb-2">
                <h2 class="text-base font-bold text-sercon-charcoal">2. Histórico Tributário Inicial</h2>
                <p class="text-xs text-slate-500 mt-0.5">
                    Em notas fiscais futuras, o sistema consultará o regime vigente na data de emissão da NF-e.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="id_regime" class="block text-xs font-bold text-sercon-charcoal mb-1.5">
                        Regime Tributário <span class="text-sercon-red">*</span>
                    </label>
                    <select id="id_regime" name="id_regime" required
                            data-regime-toggle
                            data-enq-wrapper="create-enq-wrapper"
                            data-enq-field="id_enquadramento"
                            class="w-full px-3.5 py-2.5 rounded-xl border @error('id_regime') border-sercon-red @else border-slate-300 @enderror bg-white text-sm focus:border-sercon-blue focus:ring-2 focus:ring-sercon-blue/20 outline-none">
                        @foreach ($regimes as $regime)
                            <option value="{{ $regime->id_regime }}"
                                    data-simples="{{ $regime->isSimplesNacional() ? '1' : '0' }}"
                                    @selected((string) old('id_regime') === (string) $regime->id_regime || (old('id_regime') === null && $regime->isSimplesNacional()))>
                                {{ $regime->descricao }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_regime')
                        <p class="text-xs text-sercon-red mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div id="create-enq-wrapper">
                    <label for="id_enquadramento" class="block text-xs font-bold text-sercon-charcoal mb-1.5">
                        Enquadramento (Porte) <span class="text-sercon-red">*</span>
                    </label>
                    <select id="id_enquadramento" name="id_enquadramento"
                            class="w-full px-3.5 py-2.5 rounded-xl border @error('id_enquadramento') border-sercon-red @else border-slate-300 @enderror bg-white text-sm focus:border-sercon-blue focus:ring-2 focus:ring-sercon-blue/20 outline-none">
                        <option value="">Selecione (MEI, ME ou EPP)...</option>
                        @foreach ($enquadramentos as $enq)
                            <option value="{{ $enq->id_enquadramento }}" @selected((string) old('id_enquadramento') === (string) $enq->id_enquadramento)>
                                {{ $enq->descricao }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_enquadramento')
                        <p class="text-xs text-sercon-red mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="data_inicio" class="block text-xs font-bold text-sercon-charcoal mb-1.5">
                        Data de Início da Vigência <span class="text-sercon-red">*</span>
                    </label>
                    <input id="data_inicio" name="data_inicio" type="date" required
                           value="{{ old('data_inicio', now()->startOfYear()->toDateString()) }}"
                           class="w-full px-3.5 py-2.5 rounded-xl border @error('data_inicio') border-sercon-red @else border-slate-300 @enderror bg-white text-sm focus:border-sercon-blue focus:ring-2 focus:ring-sercon-blue/20 outline-none" />
                    @error('data_inicio')
                        <p class="text-xs text-sercon-red mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="data_fim" class="block text-xs font-bold text-sercon-charcoal mb-1.5">
                        Data de Fim da Vigência
                    </label>
                    <input id="data_fim" name="data_fim" type="date"
                           value="{{ old('data_fim') }}"
                           class="w-full px-3.5 py-2.5 rounded-xl border @error('data_fim') border-sercon-red @else border-slate-300 @enderror bg-white text-sm focus:border-sercon-blue focus:ring-2 focus:ring-sercon-blue/20 outline-none" />
                    <p class="text-[11px] text-slate-400 mt-1">Deixe em branco se este for o regime atual.</p>
                    @error('data_fim')
                        <p class="text-xs text-sercon-red mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <div class="pt-4 border-t border-slate-200 flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-end gap-3">
            <a href="{{ route('empresas.index') }}"
               class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-sercon-charcoal text-sm font-semibold text-center transition-colors">
                Cancelar
            </a>
            <button type="submit"
                    class="px-6 py-2.5 rounded-xl bg-sercon-blue hover:bg-sercon-blue-dark text-white text-sm font-semibold shadow-sm transition-colors cursor-pointer">
                Cadastrar Empresa
            </button>
        </div>
    </form>
</div>
@endsection
