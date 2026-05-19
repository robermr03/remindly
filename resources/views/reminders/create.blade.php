@extends('layouts.app')

@section('title', 'Nuevo recordatorio')

@section('content')

    <div class="mb-8">
        <a href="{{ route('reminders.index') }}" class="text-xs text-gray-500 hover:text-gray-300 transition flex items-center gap-1 mb-4">
            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Volver
        </a>
        <h2 class="text-xl md:text-2xl text-[#e8e3d5] tracking-tight" style="font-family: 'DM Serif Display', serif;">
            Nuevo recordatorio
        </h2>
    </div>

    <div class="bg-[#13161f] border border-white/[0.06] rounded-xl p-5 md:p-6">
        <form method="POST" action="{{ route('reminders.store') }}" class="space-y-5">
            @csrf

            <div>
                <label class="block text-[11px] font-medium text-gray-400 uppercase tracking-widest mb-2">Título</label>
                <input type="text" name="title" value="{{ old('title') }}" required
                    class="w-full bg-white/[0.04] border border-white/10 rounded-lg px-4 py-3 text-sm text-[#e8e3d5] placeholder-gray-600 outline-none focus:border-[#c7b790]/50 transition"
                    placeholder="Ej: Tomar medicación" />
                @error('title') <p class="mt-1.5 text-xs text-red-400">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-[11px] font-medium text-gray-400 uppercase tracking-widest mb-2">Descripción <span class="normal-case text-gray-600">(opcional)</span></label>
                <textarea name="description" rows="3"
                    class="w-full bg-white/[0.04] border border-white/10 rounded-lg px-4 py-3 text-sm text-[#e8e3d5] placeholder-gray-600 outline-none focus:border-[#c7b790]/50 transition resize-none"
                    placeholder="Añade más detalles...">{{ old('description') }}</textarea>
                @error('description') <p class="mt-1.5 text-xs text-red-400">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-[11px] font-medium text-gray-400 uppercase tracking-widest mb-2">Tipo</label>
                <select name="type" id="type" onchange="updateFields()"
                    class="w-full bg-white/[0.04] border border-white/10 rounded-lg px-4 py-3 text-sm text-[#e8e3d5] outline-none focus:border-[#c7b790]/50 transition">
                    <option value="" class="bg-[#13161f]">Selecciona un tipo</option>
                    <option value="one-time" class="bg-[#13161f]" {{ old('type') === 'one-time' ? 'selected' : '' }}>Una vez</option>
                    <option value="daily"    class="bg-[#13161f]" {{ old('type') === 'daily'    ? 'selected' : '' }}>Diario</option>
                    <option value="weekly"   class="bg-[#13161f]" {{ old('type') === 'weekly'   ? 'selected' : '' }}>Semanal</option>
                </select>
                @error('type') <p class="mt-1.5 text-xs text-red-400">{{ $message }}</p> @enderror
            </div>

            {{-- Solo para one-time --}}
            <div id="field-scheduled_at" class="hidden">
                <label class="block text-[11px] font-medium text-gray-400 uppercase tracking-widest mb-2">Fecha</label>
                <input type="date" name="scheduled_at" value="{{ old('scheduled_at') }}"
                    class="w-full bg-white/[0.04] border border-white/10 rounded-lg px-4 py-3 text-sm text-[#e8e3d5] outline-none focus:border-[#c7b790]/50 transition" />
                @error('scheduled_at') <p class="mt-1.5 text-xs text-red-400">{{ $message }}</p> @enderror
            </div>

            {{-- Solo para weekly --}}
            <div id="field-day_of_week" class="hidden">
                <label class="block text-[11px] font-medium text-gray-400 uppercase tracking-widest mb-2">Día de la semana</label>
                <select name="day_of_week"
                    class="w-full bg-white/[0.04] border border-white/10 rounded-lg px-4 py-3 text-sm text-[#e8e3d5] outline-none focus:border-[#c7b790]/50 transition">
                    <option value="" class="bg-[#13161f]">Selecciona un día</option>
                    @foreach(['Lunes','Martes','Miércoles','Jueves','Viernes','Sábado','Domingo'] as $i => $day)
                        <option value="{{ $i + 1 }}" class="bg-[#13161f]" {{ old('day_of_week') == $i + 1 ? 'selected' : '' }}>
                            {{ $day }}
                        </option>
                    @endforeach
                </select>
                @error('day_of_week') <p class="mt-1.5 text-xs text-red-400">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-[11px] font-medium text-gray-400 uppercase tracking-widest mb-2">Hora</label>
                <input type="time" name="time" value="{{ old('time') }}" required
                    class="w-full bg-white/[0.04] border border-white/10 rounded-lg px-4 py-3 text-sm text-[#e8e3d5] outline-none focus:border-[#c7b790]/50 transition" />
                @error('time') <p class="mt-1.5 text-xs text-red-400">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center gap-3 pt-1">
                <button type="submit"
                    class="bg-[#c7b790] hover:bg-[#d4c4a0] active:scale-[0.99] text-[#0f1117] font-medium text-sm px-6 py-2.5 rounded-lg transition">
                    Crear recordatorio
                </button>
                <a href="{{ route('reminders.index') }}" class="text-sm text-gray-500 hover:text-gray-300 transition">
                    Cancelar
                </a>
            </div>

        </form>
    </div>

@endsection

@push('scripts')
<script>
    function updateFields() {
        const type = document.getElementById('type').value;
        document.getElementById('field-scheduled_at').classList.toggle('hidden', type !== 'one-time');
        document.getElementById('field-day_of_week').classList.toggle('hidden', type !== 'weekly');
    }
    updateFields();
</script>
@endpush
