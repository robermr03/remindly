@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')


        {{-- Header --}}
        <div class="flex items-center justify-between mb-6 md:mb-8">
            <div>
                <h2 class="text-xl md:text-2xl text-[#e8e3d5] tracking-tight" style="font-family: 'DM Serif Display', serif;">
                    Hola, {{ auth()->user()->name }} 👋
                </h2>
                <p class="text-xs md:text-sm text-gray-500 mt-1">{{ now()->format('l, d \d\e F \d\e Y') }}</p>
            </div>
            <a href="#" class="flex items-center gap-2 bg-[#c7b790] hover:bg-[#d4c4a0] text-[#0f1117] text-sm font-medium px-4 py-2 rounded-lg transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span class="hidden sm:inline">Nuevo recordatorio</span>
            </a>
        </div>

        {{-- Métricas --}}
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 md:gap-4 mb-6 md:mb-8">
            @foreach ([
                ['label' => 'Total',    'value' => $total,   'icon' => 'M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9'],
                ['label' => 'Activos',  'value' => $activos, 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
                ['label' => 'Hoy',      'value' => $hoy,     'icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'],
                ['label' => 'Enviados', 'value' => $enviados,'icon' => 'M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z'],
            ] as $metric)
            <div class="bg-[#13161f] border border-white/[0.06] rounded-xl p-4 md:p-5">
                <div class="flex items-center justify-between mb-3">
                    <p class="text-[11px] text-gray-500 uppercase tracking-widest">{{ $metric['label'] }}</p>
                    <svg class="w-4 h-4 text-gray-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $metric['icon'] }}"/>
                    </svg>
                </div>
                <p class="text-2xl font-medium text-[#e8e3d5]">{{ $metric['value'] }}</p>
            </div>
            @endforeach
        </div>

        {{-- Tabla de recordatorios --}}
        <div class="bg-[#13161f] border border-white/[0.06] rounded-xl overflow-hidden">
            <div class="flex items-center justify-between px-5 md:px-6 py-4 border-b border-white/[0.06]">
                <p class="text-[11px] text-gray-500 uppercase tracking-widest">Recordatorios</p>
                <a href="#" class="text-xs text-[#c7b790] hover:text-[#d4c4a0] transition">Ver todos</a>
            </div>

            {{-- Cuando tengas datos: @forelse(auth()->user()->reminders()->latest()->take(5)->get() as $reminder) --}}
            @forelse($reminders as $reminder)
            <div class="flex items-center justify-between px-5 md:px-6 py-4 border-b border-white/[0.04] last:border-0 gap-4">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-2 h-2 rounded-full transition {{ $reminder->is_active ?  'bg-emerald-500' : 'bg-gray-600'}}  shrink-0"></div>
                    <div class="min-w-0">
                        <p class="text-sm text-[#e8e3d5] truncate">{{ $reminder->title }}</p>
                        <p class="text-xs text-gray-500 mt-0.5">{{ $reminder->next_run_at?->diffForHumans() }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-3 shrink-0">
                    <span class="hidden sm:inline-block text-[11px] px-2.5 py-1 rounded-full
                        {{ $reminder->type === 'daily' ? 'bg-blue-500/10 text-blue-400' : '' }}
                        {{ $reminder->type === 'weekly' ? 'bg-purple-500/10 text-purple-400' : '' }}
                        {{ $reminder->type === 'one-time' ? 'bg-amber-500/10 text-amber-400' : '' }}">
                        {{ $reminder->type }}
                    </span>
                    <button class="text-gray-600 hover:text-gray-300 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"/></svg>
                    </button>
                </div>
            </div>
            @empty
            <div class="flex flex-col items-center justify-center py-14 px-6 text-center">
                <div class="w-12 h-12 rounded-2xl bg-white/[0.03] border border-white/[0.06] flex items-center justify-center mb-4">
                    <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                </div>
                <p class="text-sm text-gray-400 mb-1">No tienes recordatorios todavía</p>
                <p class="text-xs text-gray-600 mb-4">Crea tu primero y empieza a organizarte</p>
                <a href="#" class="text-xs text-[#c7b790] hover:text-[#d4c4a0] transition">
                    + Crear recordatorio
                </a>
            </div>
            @endforelse
        </div>

    <script>
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');
        function toggleMenu() {
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        }
        document.getElementById('menu-btn').addEventListener('click', toggleMenu);
    </script>

@endsection
