<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Remindly')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
</head>
<body class="min-h-screen bg-[#0f1117]" style="font-family: 'DM Sans', sans-serif;">

    {{-- Mobile topbar --}}
    <header class="md:hidden flex items-center justify-between px-4 py-4 bg-[#13161f] border-b border-white/[0.06]">
        <h1 class="text-lg text-[#e8e3d5] tracking-tight" style="font-family: 'DM Serif Display', serif;">Remindly</h1>
        <button id="menu-btn" class="text-gray-400 hover:text-gray-200 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>
    </header>

    <div id="overlay" class="md:hidden fixed inset-0 bg-black/60 z-20 hidden" onclick="toggleMenu()"></div>

    {{-- Sidebar --}}
    <aside id="sidebar" class="fixed top-0 left-0 h-full w-56 bg-[#13161f] border-r border-white/[0.06] flex flex-col z-30 -translate-x-full md:translate-x-0 transition-transform duration-200">
        <div class="px-6 py-7 border-b border-white/[0.06]">
            <h1 class="text-xl text-[#e8e3d5] tracking-tight" style="font-family: 'DM Serif Display', serif;">Remindly</h1>
            <p class="text-[11px] text-gray-600 mt-0.5">Gestor de recordatorios</p>
        </div>
        <nav class="flex-1 px-3 py-4 space-y-1">
            @php
                $nav = [
                    ['label' => 'Dashboard',      'route' => 'dashboard',      'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
                    ['label' => 'Recordatorios',  'route' => 'reminders.index', 'icon' => 'M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9'],
                    ['label' => 'Historial',      'route' => 'logs.index',      'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2'],
                    ['label' => 'Configuración',  'route' => 'settings',        'icon' => 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065zM15 12a3 3 0 11-6 0 3 3 0 016 0z'],
                ];
            @endphp

            @foreach($nav as $item)
                @if(Route::has($item['route']))
                    @php $active = request()->routeIs($item['route']); @endphp
                    <a href="{{ route($item['route']) }}"
                        class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm transition
                            {{ $active ? 'bg-[#c7b790]/10 text-[#c7b790]' : 'text-gray-500 hover:text-gray-300 hover:bg-white/[0.04]' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $item['icon'] }}"/>
                        </svg>
                        {{ $item['label'] }}
                    </a>
                @endif
            @endforeach
        </nav>
        <div class="px-3 py-4 border-t border-white/[0.06]">
            <div class="flex items-center gap-3 px-3 py-2 mb-1">
                <div class="w-7 h-7 rounded-full bg-[#c7b790]/10 border border-[#c7b790]/20 flex items-center justify-center text-xs font-medium text-[#c7b790] shrink-0">
                    {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                </div>
                <div class="min-w-0">
                    <p class="text-xs font-medium text-[#e8e3d5] truncate">{{ auth()->user()->name }}</p>
                    <p class="text-[10px] text-gray-600 truncate">{{ auth()->user()->email }}</p>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex items-center gap-3 w-full px-3 py-2 rounded-lg text-gray-500 hover:text-red-400 hover:bg-red-400/[0.06] text-sm transition">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    Cerrar sesión
                </button>
            </form>
        </div>
    </aside>

    {{-- Contenido --}}
    <main class="md:ml-56 p-4 md:p-8">
        @yield('content')
    </main>

    <script>
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');
        function toggleMenu() {
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        }
        document.getElementById('menu-btn').addEventListener('click', toggleMenu);
    </script>

    @stack('scripts')

</body>
</html>
