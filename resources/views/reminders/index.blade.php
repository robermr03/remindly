@extends('layouts.app')

@section('title', 'Recordatorios')

@section('content')
    <div class="flex items-center justify-between mb-6 md:mb-8">
        <div>
            <h2 class="text-xl md:text-2xl text-[#e8e3d5] tracking-tight" style="font-family: 'DM Serif Display', serif;">
                Recordatorios
            </h2>
            <p class="text-xs md:text-sm text-gray-500 mt-1">Gestiona todos tus recordatorios</p>
        </div>
        <a href="{{ route('reminders.create') }}"
            class="flex items-center gap-2 bg-[#c7b790] hover:bg-[#d4c4a0] text-[#0f1117] text-sm font-medium px-4 py-2 rounded-lg transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span class="hidden sm:inline">Nuevo recordatorio</span>
        </a>
    </div>

    @if (session('status'))
        <div class="mb-6 px-4 py-3 rounded-lg bg-emerald-500/10 border border-emerald-500/20 text-sm text-emerald-400">
            {{ session('status') }}
        </div>
    @endif

    <div class="bg-[#13161f] border border-white/[0.06] rounded-xl overflow-hidden">

        @forelse($reminders as $reminder)
        <div class="flex items-center justify-between px-5 py-4 border-b border-white/[0.04] last:border-0 gap-4">

            <div class="flex items-center gap-3 min-w-0">
                {{-- Indicador activo/inactivo --}}
                <form method="POST" action="{{ route('reminders.toggle', $reminder) }}">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="shrink-0">
                        <div class="w-2 h-2 rounded-full transition {{ $reminder->is_active ? 'bg-emerald-500' : 'bg-gray-600' }}"></div>
                    </button>
                </form>

                <div class="min-w-0">
                    <p class="text-sm text-[#e8e3d5] truncate">{{ $reminder->title }}</p>
                    <p class="text-xs text-gray-500 mt-0.5">
                        {{ $reminder->next_run_at?->diffForHumans() ?? 'Sin fecha' }}
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-3 shrink-0">
                {{-- Badge tipo --}}
                <span class="hidden sm:inline-block text-[11px] px-2.5 py-1 rounded-full
                    {{ $reminder->type === 'daily'    ? 'bg-blue-500/10 text-blue-400'   : '' }}
                    {{ $reminder->type === 'weekly'   ? 'bg-purple-500/10 text-purple-400' : '' }}
                    {{ $reminder->type === 'one-time' ? 'bg-amber-500/10 text-amber-400' : '' }}">
                    {{ $reminder->type }}
                </span>

                {{-- Acciones --}}
                <a href="{{ route('reminders.edit', $reminder) }}"
                    class="text-gray-500 hover:text-gray-300 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                </a>

                <form method="POST" action="{{ route('reminders.destroy', $reminder) }}"
                    onsubmit="return confirm('¿Eliminar este recordatorio?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-gray-500 hover:text-red-400 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    </button>
                </form>
            </div>

        </div>
        @empty
        <div class="flex flex-col items-center justify-center py-14 px-6 text-center">
            <div class="w-12 h-12 rounded-2xl bg-white/[0.03] border border-white/[0.06] flex items-center justify-center mb-4">
                <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
            </div>
            <p class="text-sm text-gray-400 mb-1">No tienes recordatorios todavía</p>
            <p class="text-xs text-gray-600 mb-4">Crea tu primero y empieza a organizarte</p>
            <a href="{{ route('reminders.create') }}" class="text-xs text-[#c7b790] hover:text-[#d4c4a0] transition">
                + Crear recordatorio
            </a>
        </div>
        @endforelse

    </div>
@endsection
