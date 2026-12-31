<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>@yield('title', 'Sistema de Análise Fiscal (DAE)') — SERCON Serviços Contábeis</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Lora:ital,wght@0,600;1,600;1,700&display=swap" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'sercon-blue': '#00668E',
                        'sercon-blue-dark': '#004E6D',
                        'sercon-red': '#E31E24',
                        'sercon-charcoal': '#57524F',
                        'sercon-ice': '#F7F9FA',
                    },
                    fontFamily: {
                        sans: ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                        serif: ['Lora', 'Georgia', 'serif'],
                    },
                },
            },
        };
    </script>
    <link rel="stylesheet" href="{{ asset('css/sercon.css') }}" />
    <script src="{{ asset('js/app.js') }}" defer></script>
</head>
<body class="min-h-screen flex flex-col font-sans antialiased">

    <!-- TOP BRAND HEADER -->
    <header class="bg-white border-b border-slate-200 sticky top-0 z-30 shadow-sm">
        <div class="h-1 w-full bg-sercon-red"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-3">
            <a href="{{ route('hub.index') }}" class="flex items-center gap-3 group focus:outline-none min-w-0">
                <div class="flex items-center gap-2.5 shrink-0">
                    <svg width="34" height="38" viewBox="0 0 60 66" fill="none" xmlns="http://www.w3.org/2000/svg" class="shrink-0">
                        <path d="M44 18C44 10 37 5 28 5C18 5 12 11 12 18.5C12 26 19 29.5 29.5 32C40 34.5 47 38.5 47 46.5" stroke="#00668E" stroke-width="5.5" stroke-linecap="round"/>
                        <path d="M13 21C13 29 20 33 30 35.5C40 38 44 41.5 44 48C44 53.5 38 56 29 56C20 56 14 52 14 46" stroke="#E31E24" stroke-width="5.5" stroke-linecap="round"/>
                        <path d="M5 62C19 56.5 41 56.5 55 62" stroke="#E31E24" stroke-width="4" stroke-linecap="round"/>
                    </svg>
                    <div class="leading-none">
                        <div class="font-serif italic font-bold text-xl tracking-wide text-sercon-charcoal group-hover:text-sercon-blue transition-colors">SERCON</div>
                        <div class="text-[9px] font-bold tracking-[0.16em] uppercase mt-0.5">
                            <span class="text-sercon-blue">SERVIÇOS</span> <span class="text-sercon-red">CONTÁBEIS</span>
                        </div>
                    </div>
                </div>
                <div class="hidden lg:block h-8 w-px bg-slate-200 mx-1"></div>
                <span class="hidden lg:inline-block text-xs font-medium text-sercon-charcoal bg-slate-100 px-2.5 py-1 rounded-full whitespace-nowrap">
                    Sistema de Análise Fiscal (DAE)
                </span>
            </a>

            <!-- Desktop Navigation -->
            <nav class="hidden md:flex items-center gap-2">
                <a href="{{ route('hub.index') }}"
                   class="text-sm font-medium px-3 py-1.5 rounded-lg transition-colors {{ request()->routeIs('hub.*') ? 'text-sercon-blue bg-sercon-blue/10' : 'text-sercon-charcoal hover:text-sercon-blue hover:bg-slate-100' }}">
                    Central de Empresas
                </a>
                <a href="{{ route('empresas.index') }}"
                   class="text-sm font-medium px-3 py-1.5 rounded-lg transition-colors {{ request()->routeIs('empresas.index', 'empresas.create', 'empresas.edit', 'empresas.confirm-delete') ? 'text-sercon-blue bg-sercon-blue/10' : 'text-sercon-charcoal hover:text-sercon-blue hover:bg-slate-100' }}">
                    Empresas
                </a>
                <button type="button" data-open-company-modal
                        class="text-sm font-semibold text-white bg-sercon-blue hover:bg-sercon-blue-dark px-3.5 py-1.5 rounded-lg shadow-sm transition-colors flex items-center gap-1.5 cursor-pointer">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    <span>Selecionar Empresa</span>
                </button>
            </nav>

            <!-- Mobile Action + Menu Button -->
            <div class="flex md:hidden items-center gap-2 shrink-0">
                <button type="button" data-open-company-modal aria-label="Selecionar Empresa"
                        class="p-2 rounded-lg bg-sercon-blue text-white hover:bg-sercon-blue-dark transition-colors cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </button>
                <button type="button" id="mobile-menu-toggle" aria-expanded="false" aria-label="Abrir menu"
                        class="p-2 rounded-lg text-sercon-charcoal hover:bg-slate-100 border border-slate-200 transition-colors cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
            </div>
        </div>

        <!-- Mobile Drawer Navigation -->
        <nav id="mobile-menu" class="hidden md:hidden border-t border-slate-200 bg-white px-4 py-3 space-y-1.5 shadow-inner">
            <a href="{{ route('hub.index') }}"
               class="block px-3 py-2.5 rounded-lg text-sm font-semibold {{ request()->routeIs('hub.*') ? 'bg-sercon-blue/10 text-sercon-blue' : 'text-sercon-charcoal hover:bg-slate-100' }}">
                Central de Empresas
            </a>
            <a href="{{ route('empresas.index') }}"
               class="block px-3 py-2.5 rounded-lg text-sm font-semibold {{ request()->routeIs('empresas.index') ? 'bg-sercon-blue/10 text-sercon-blue' : 'text-sercon-charcoal hover:bg-slate-100' }}">
                Consultar Empresas
            </a>
            <a href="{{ route('empresas.create') }}"
               class="block px-3 py-2.5 rounded-lg text-sm font-semibold {{ request()->routeIs('empresas.create') ? 'bg-sercon-blue/10 text-sercon-blue' : 'text-sercon-charcoal hover:bg-slate-100' }}">
                + Cadastrar Nova Empresa
            </a>
            <button type="button" data-open-company-modal
                    class="w-full mt-2 px-3 py-2.5 rounded-lg bg-sercon-blue hover:bg-sercon-blue-dark text-white text-sm font-semibold text-center cursor-pointer">
                Selecionar Empresa
            </button>
        </nav>
    </header>

    <!-- MAIN APPLICATION CONTAINER -->
    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-5 sm:py-8">
        @yield('content')
    </main>

    <!-- INSTITUTIONAL FOOTER -->
    <footer class="mt-auto bg-sercon-blue text-white">
        <div class="h-1 w-full bg-sercon-red"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex flex-col sm:flex-row items-center justify-between gap-2 sm:gap-3 text-xs text-center sm:text-left">
            <div class="flex flex-wrap items-center justify-center sm:justify-start gap-x-3 gap-y-1 text-white/95">
                <span class="font-semibold">SERCON Serviços Contábeis</span>
                <span class="hidden sm:inline text-white/40">|</span>
                <span>(87) 3861-2721</span>
                <span class="hidden sm:inline text-white/40">|</span>
                <span>Petrolina - PE</span>
            </div>
            <div class="text-white/80">Apuração DAE 058-2 — Apostila Revisada</div>
        </div>
    </footer>

    <!-- GLOBAL MODAL: SELECIONAR EMPRESA -->
    <div id="company-modal" data-search-url="{{ route('empresas.buscar') }}"
         class="fixed inset-0 z-50 hidden items-center justify-center p-3 sm:p-4 bg-slate-900/65 backdrop-blur-sm">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl h-[520px] max-h-[90vh] flex flex-col overflow-hidden fade-in border border-slate-200">
            <div class="bg-sercon-blue px-5 sm:px-6 py-4 flex items-center justify-between text-white shrink-0">
                <div class="min-w-0 pr-3">
                    <h3 class="text-base sm:text-lg font-bold">Selecionar Empresa</h3>
                    <p class="text-xs text-white/80 truncate">Digite a Razão Social, CNPJ ou UF para filtrar instantaneamente</p>
                </div>
                <button type="button" data-close-company-modal class="p-1.5 rounded-lg hover:bg-white/15 transition-colors cursor-pointer shrink-0" aria-label="Fechar modal">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div class="p-4 sm:p-5 flex-1 min-h-0 flex flex-col">
                <div class="relative mb-4 shrink-0">
                    <svg class="w-5 h-5 text-slate-400 absolute left-3.5 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input id="modal-search-input" type="text" autocomplete="off"
                           placeholder="Ex.: Petrolina Alimentos, Vale, PE ou 12.345..."
                           class="w-full pl-11 pr-4 py-2.5 rounded-xl border border-slate-300 bg-white text-slate-900 placeholder-slate-400 focus:border-sercon-blue focus:ring-2 focus:ring-sercon-blue/20 outline-none text-sm transition-all" />
                </div>
                <div id="modal-company-list" class="flex-1 min-h-0 overflow-y-auto space-y-2 pr-1"></div>
            </div>
            <div class="bg-slate-50 px-4 sm:px-6 py-3 border-t border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs text-sercon-charcoal shrink-0">
                <span>Clique em uma empresa para abrir seu Dashboard Fiscal</span>
                <a href="{{ route('empresas.create') }}" class="font-semibold text-sercon-blue hover:underline whitespace-nowrap">
                    + Cadastrar nova empresa
                </a>
            </div>
        </div>
    </div>

    <!-- TOAST NOTIFICATIONS -->
    @if (session('success'))
        <div data-toast role="status"
             class="fixed bottom-4 left-4 right-4 sm:left-auto sm:right-5 sm:bottom-5 sm:max-w-md z-[60] bg-slate-900 text-white px-4 py-3 rounded-xl shadow-xl text-sm font-medium flex items-center justify-between gap-3 border-l-4 border-emerald-400 fade-in">
            <span>{{ session('success') }}</span>
            <button type="button" data-toast-close class="text-white/60 hover:text-white cursor-pointer" aria-label="Fechar aviso">✕</button>
        </div>
    @endif

    @if (session('error'))
        <div data-toast role="alert"
             class="fixed bottom-4 left-4 right-4 sm:left-auto sm:right-5 sm:bottom-5 sm:max-w-md z-[60] bg-slate-900 text-white px-4 py-3 rounded-xl shadow-xl text-sm font-medium flex items-center justify-between gap-3 border-l-4 border-sercon-red fade-in">
            <span>{{ session('error') }}</span>
            <button type="button" data-toast-close class="text-white/60 hover:text-white cursor-pointer" aria-label="Fechar aviso">✕</button>
        </div>
    @endif

    @stack('modals')
</body>
</html>
