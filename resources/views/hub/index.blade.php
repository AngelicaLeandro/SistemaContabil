@extends('layouts.app')

@section('title', 'Central de Empresas')

@section('content')
<div class="fade-in space-y-6 sm:space-y-8">
    <!-- HERO -->
    <section class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 sm:p-8 lg:p-10">
        <span class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-sercon-red mb-2">
            <span class="w-2 h-2 rounded-full bg-sercon-red"></span> Central de Empresas
        </span>
        <h1 class="text-2xl sm:text-4xl font-bold text-sercon-blue leading-tight">
            Bem-vindo ao Sistema de Análise Fiscal
        </h1>
        <p class="mt-2.5 text-sm sm:text-base text-sercon-charcoal max-w-2xl">
            Gerencie o cadastro fiscal e o histórico tributário das empresas clientes para a apuração automatizada de DAE 058-2 conforme a Apostila de Trabalho Revisada da SERCON.
        </p>
        <div class="mt-6 flex flex-col sm:flex-row flex-wrap gap-3">
            <button type="button" data-open-company-modal
                    class="w-full sm:w-auto px-5 py-3 rounded-xl bg-sercon-blue hover:bg-sercon-blue-dark text-white font-semibold text-sm shadow-sm transition-all cursor-pointer text-center">
                Selecionar Empresa
            </button>
            <a href="{{ route('empresas.create') }}"
               class="w-full sm:w-auto px-5 py-3 rounded-xl bg-white hover:bg-slate-50 text-sercon-blue border-2 border-sercon-blue font-semibold text-sm transition-all text-center">
                + Cadastrar Nova Empresa
            </a>
            <a href="{{ route('empresas.index') }}"
               class="w-full sm:w-auto px-5 py-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-sercon-charcoal font-semibold text-sm transition-all text-center">
                Consultar Empresas ({{ $totalEmpresas }})
            </a>
        </div>
    </section>

    <!-- RESUMOS GLOBAIS (DADOS FICTÍCIOS) -->
    <section class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="bg-white rounded-xl border border-amber-200 border-l-4 border-l-amber-500 p-4 flex items-center justify-between gap-4 shadow-sm">
            <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-2">
                    <p class="text-xs font-bold uppercase tracking-wider text-amber-700">Resumo Global de Pendências</p>
                    <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-amber-50 text-amber-700 border border-amber-200">Demonstrativo</span>
                </div>
                <p class="text-sm text-sercon-charcoal mt-1">
                    <strong>{{ $resumoGlobal['pendencias'] }} itens</strong> aguardando revisão fiscal.
                </p>
            </div>
            <span class="text-2xl sm:text-3xl font-bold text-amber-600 shrink-0">{{ $resumoGlobal['pendencias'] }}</span>
        </div>

        <div class="bg-white rounded-xl border border-red-200 border-l-4 border-l-sercon-red p-4 flex items-center justify-between gap-4 shadow-sm">
            <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-2">
                    <p class="text-xs font-bold uppercase tracking-wider text-sercon-red">Alertas de Devolução (SEFAZ)</p>
                    <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-red-50 text-sercon-red border border-red-200">Demonstrativo</span>
                </div>
                <p class="text-sm text-sercon-charcoal mt-1">
                    <strong>{{ $resumoGlobal['devolucoes'] }} possíveis devoluções</strong> detectadas.
                </p>
            </div>
            <span class="text-2xl sm:text-3xl font-bold text-sercon-red shrink-0">{{ $resumoGlobal['devolucoes'] }}</span>
        </div>
    </section>

    <!-- ACESSADAS RECENTEMENTE -->
    <section>
        <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
            <h2 class="text-lg font-bold text-sercon-charcoal">Acessadas Recentemente</h2>
            <button type="button" data-open-company-modal class="text-xs font-semibold text-sercon-blue hover:underline cursor-pointer">
                Ver todas →
            </button>
        </div>

        @if ($recentes->isEmpty())
            <div class="bg-white rounded-2xl border border-dashed border-slate-300 p-8 sm:p-10 text-center">
                <div class="mx-auto w-12 h-12 rounded-2xl bg-sercon-blue/10 text-sercon-blue flex items-center justify-center mb-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                </div>
                <h3 class="text-base font-bold text-sercon-charcoal">Nenhuma empresa cadastrada ainda</h3>
                <p class="text-sm text-slate-500 mt-1 max-w-md mx-auto">
                    Cadastre a primeira empresa cliente para visualizar o Dashboard Fiscal e gerenciar seu histórico tributário.
                </p>
                <a href="{{ route('empresas.create') }}"
                   class="mt-5 inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-sercon-blue hover:bg-sercon-blue-dark text-white text-sm font-semibold transition-colors">
                    + Cadastrar Primeira Empresa
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach ($recentes as $empresa)
                    @php
                        $kpis = $empresa->mock_kpis;
                    @endphp
                    <form method="POST" action="{{ route('empresas.selecionar', $empresa) }}" class="h-full">
                        @csrf
                        <button type="submit"
                                class="w-full h-full text-left bg-white rounded-xl border border-slate-200 hover:border-sercon-blue p-5 shadow-sm hover:shadow-md transition-all group flex flex-col cursor-pointer">
                            <div class="flex items-start justify-between gap-2">
                                <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full bg-sercon-blue/10 text-sercon-blue">
                                    {{ $empresa->uf?->sigla ?? '—' }}
                                </span>
                                @if ($kpis['devolucoes'] > 0)
                                    <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full bg-red-50 text-sercon-red border border-red-200">
                                        {{ $kpis['devolucoes'] }} {{ $kpis['devolucoes'] === 1 ? 'devolução' : 'devoluções' }}
                                    </span>
                                @endif
                            </div>

                            <h3 class="font-bold text-sercon-charcoal group-hover:text-sercon-blue mt-3 text-base leading-snug">
                                {{ $empresa->razao_social }}
                            </h3>
                            <p class="text-xs text-slate-500 mt-0.5">{{ $empresa->cnpj }}</p>

                            <div class="mt-auto pt-4">
                                <div class="pt-3 border-t border-slate-100 flex flex-wrap items-center justify-between gap-2 text-xs">
                                    <span class="font-medium text-sercon-charcoal">{{ $empresa->regime_atual_label }}</span>
                                    <span class="font-bold text-sercon-blue whitespace-nowrap" title="DAE do mês (valor demonstrativo)">
                                        R$ {{ number_format($kpis['dae_mes'], 3, ',', '.') }}
                                    </span>
                                </div>
                                @if ($empresa->ultimo_acesso)
                                    <p class="text-[11px] text-slate-400 mt-1.5">
                                        Último acesso: {{ $empresa->ultimo_acesso->diffForHumans() }}
                                    </p>
                                @endif
                            </div>
                        </button>
                    </form>
                @endforeach
            </div>
        @endif
    </section>
</div>
@endsection
