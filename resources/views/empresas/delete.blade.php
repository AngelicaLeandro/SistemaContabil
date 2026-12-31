@extends('layouts.app')

@section('title', 'Confirmar Exclusão — ' . $empresa->razao_social)

@section('content')
<div class="fade-in max-w-xl mx-auto space-y-5">
    <a href="{{ route('empresas.index') }}" class="text-xs font-semibold text-sercon-blue hover:underline inline-block">
        ← Voltar para Empresas
    </a>

    <div class="bg-white rounded-2xl border border-red-200 border-t-4 border-t-sercon-red shadow-sm p-6 sm:p-8 space-y-5">
        <div class="flex items-start gap-3">
            <div class="w-10 h-10 rounded-xl bg-red-50 text-sercon-red flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>
            </div>
            <div>
                <h1 class="text-xl font-bold text-sercon-red">Confirmar Exclusão Definitiva</h1>
                <p class="text-sm text-sercon-charcoal mt-1">
                    Esta ação não poderá ser desfeita. Confira os dados da empresa antes de confirmar:
                </p>
            </div>
        </div>

        <dl class="rounded-xl bg-slate-50 border border-slate-200 p-4 space-y-2 text-sm">
            <div class="flex flex-col sm:flex-row sm:justify-between gap-0.5">
                <dt class="text-xs font-bold uppercase text-slate-500">Razão Social</dt>
                <dd class="font-bold text-sercon-charcoal">{{ $empresa->razao_social }}</dd>
            </div>
            <div class="flex flex-col sm:flex-row sm:justify-between gap-0.5">
                <dt class="text-xs font-bold uppercase text-slate-500">CNPJ</dt>
                <dd class="font-mono text-slate-700">{{ $empresa->cnpj }}</dd>
            </div>
            <div class="flex flex-col sm:flex-row sm:justify-between gap-0.5">
                <dt class="text-xs font-bold uppercase text-slate-500">UF</dt>
                <dd class="text-slate-700">{{ $empresa->uf?->sigla ?? '—' }}</dd>
            </div>
            <div class="flex flex-col sm:flex-row sm:justify-between gap-0.5">
                <dt class="text-xs font-bold uppercase text-slate-500">Histórico Tributário</dt>
                <dd class="text-slate-700">
                    {{ $empresa->tributacoes->count() }} {{ $empresa->tributacoes->count() === 1 ? 'registro será removido' : 'registros serão removidos' }}
                </dd>
            </div>
        </dl>

        <div class="flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-end gap-3 pt-2">
            <a href="{{ route('empresas.index') }}"
               class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-sercon-charcoal text-sm font-semibold text-center transition-colors">
                Cancelar
            </a>
            <form method="POST" action="{{ route('empresas.destroy', $empresa) }}" class="m-0">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="w-full sm:w-auto px-5 py-2.5 rounded-xl bg-sercon-red hover:bg-red-700 text-white text-sm font-semibold shadow-sm transition-colors cursor-pointer">
                    Confirmar Exclusão
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
