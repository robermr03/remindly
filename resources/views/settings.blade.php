@extends('layouts.app')

@section('title', 'Settings')

@section('content')

    {{-- Main --}}
    <main class="md:ml-56 p-4 md:p-8">
        <div class="max-w-3xl mx-auto">
            <div class="mb-8">
                <h2 class="text-xl md:text-2xl text-[#e8e3d5] tracking-tight" style="font-family: 'DM Serif Display', serif;">Configuración</h2>
                <p class="text-sm text-gray-500 mt-1">Gestiona tu cuenta y preferencias</p>
            </div>

            {{-- Mensajes de éxito --}}
            @if(session('status'))
            <div class="mb-6 px-4 py-3 rounded-lg bg-emerald-500/10 border border-emerald-500/20 text-sm text-emerald-400">
                {{ session('status') }}
            </div>
            @endif

            {{-- Perfil --}}
            <section class="bg-[#13161f] border border-white/[0.06] rounded-xl p-5 md:p-6 mb-4">
                <h3 class="text-sm font-medium text-[#e8e3d5] mb-1">Información personal</h3>
                <p class="text-xs text-gray-500 mb-5">Actualiza tu nombre y dirección de email</p>

                <form method="POST" action="{{ route('user-profile-information.update') }}" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-[11px] font-medium text-gray-400 uppercase tracking-widest mb-2">Nombre</label>
                        <input
                            type="text"
                            name="name"
                            value="{{ auth()->user()->name }}"
                            class="w-full bg-white/[0.04] border border-white/10 rounded-lg px-4 py-3 text-sm text-[#e8e3d5] outline-none focus:border-[#c7b790]/50 transition" />
                        @error('name') <p class="mt-1.5 text-xs text-red-400">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-[11px] font-medium text-gray-400 uppercase tracking-widest mb-2">Email</label>
                        <input
                            type="email"
                            value="{{ auth()->user()->email }}"
                            disabled
                            class="w-full bg-white/[0.02] border border-white/[0.06] rounded-lg px-4 py-3 text-sm text-gray-500 cursor-not-allowed" />
                        <p class="mt-1.5 text-xs text-gray-600">Para cambiar tu email contacta con soporte</p>
                    </div>

                    <div class="pt-1">
                        <button type="submit" class="bg-[#c7b790] hover:bg-[#d4c4a0] text-[#0f1117] text-sm font-medium px-5 py-2.5 rounded-lg transition cursor-pointer">
                            Guardar cambios
                        </button>
                    </div>
                </form>
            </section>

            {{-- Contraseña --}}
            <section class="bg-[#13161f] border border-white/[0.06] rounded-xl p-5 md:p-6 mb-4">
                <h3 class="text-sm font-medium text-[#e8e3d5] mb-1">Contraseña</h3>
                <p class="text-xs text-gray-500 mb-5">Mínimo 8 caracteres</p>

                <form method="POST" action="{{ route('user-password.update') }}" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-[11px] font-medium text-gray-400 uppercase tracking-widest mb-2">Contraseña actual</label>
                        <input
                            type="password"
                            name="current_password"
                            class="w-full bg-white/[0.04] border border-white/10 rounded-lg px-4 py-3 text-sm text-[#e8e3d5] outline-none focus:border-[#c7b790]/50 transition" />
                        @error('current_password') <p class="mt-1.5 text-xs text-red-400">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-[11px] font-medium text-gray-400 uppercase tracking-widest mb-2">Nueva contraseña</label>
                        <input
                            type="password"
                            name="password"
                            class="w-full bg-white/[0.04] border border-white/10 rounded-lg px-4 py-3 text-sm text-[#e8e3d5] outline-none focus:border-[#c7b790]/50 transition" />
                        @error('password') <p class="mt-1.5 text-xs text-red-400">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-[11px] font-medium text-gray-400 uppercase tracking-widest mb-2">Confirmar contraseña</label>
                        <input
                            type="password"
                            name="password_confirmation"
                            class="w-full bg-white/[0.04] border border-white/10 rounded-lg px-4 py-3 text-sm text-[#e8e3d5] outline-none focus:border-[#c7b790]/50 transition" />
                    </div>

                    <div class="pt-1">
                        <button type="submit" class="bg-[#c7b790] hover:bg-[#d4c4a0] text-[#0f1117] text-sm font-medium px-5 py-2.5 rounded-lg transition cursor-pointer">
                            Actualizar contraseña
                        </button>
                    </div>
                </form>
            </section>

            {{-- Zona horaria --}}
            <section class="bg-[#13161f] border border-white/[0.06] rounded-xl p-5 md:p-6 mb-4">
                <h3 class="text-sm font-medium text-[#e8e3d5] mb-1">Zona horaria</h3>
                <p class="text-xs text-gray-500 mb-5">Importante para que los recordatorios se envíen a la hora correcta</p>

                <form method="POST" action="{{ route('settings.timezone') }}" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-[11px] font-medium text-gray-400 uppercase tracking-widest mb-2">Zona horaria</label>
                        <select
                            name="timezone"
                            class="w-full bg-white/[0.04] border border-white/10 rounded-lg px-4 py-3 text-sm text-[#e8e3d5] outline-none focus:border-[#c7b790]/50 transition">
                            @foreach(timezone_identifiers_list() as $tz)
                            <option value="{{ $tz }}" {{ (auth()->user()->timezone ?? 'Europe/Madrid') === $tz ? 'selected' : '' }}
                                class="bg-[#13161f]">
                                {{ $tz }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="pt-1">
                        <button type="submit" class="bg-[#c7b790] hover:bg-[#d4c4a0] text-[#0f1117] text-sm font-medium px-5 py-2.5 rounded-lg transition opacity-100 cursor-pointer">
                            Guardar
                        </button>
                    </div>
                </form>
            </section>

            {{-- Notificaciones --}}
            <section class="bg-[#13161f] border border-white/[0.06] rounded-xl p-5 md:p-6 mb-4">
                <h3 class="text-sm font-medium text-[#e8e3d5] mb-1">Notificaciones</h3>
                <p class="text-xs text-gray-500 mb-5">Elige cómo quieres recibir tus recordatorios</p>

                <div class="space-y-4">
                    @foreach([
                    ['label' => 'Notificaciones por email', 'desc' => 'Recibe un email cuando se active un recordatorio', 'key' => 'email_notifications'],
                    ['label' => 'Resumen diario', 'desc' => 'Un email cada mañana con los recordatorios del día', 'key' => 'daily_summary'],
                    ] as $pref)
                    <div class="flex items-center justify-between py-2 border-b border-white/[0.04] last:border-0">
                        <div>
                            <p class="text-sm text-[#e8e3d5]">{{ $pref['label'] }}</p>
                            <p class="text-xs text-gray-500 mt-0.5">{{ $pref['desc'] }}</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-not-allowed opacity-50">
                            <input type="checkbox" class="sr-only peer" disabled>
                            <div class="w-9 h-5 bg-white/10 rounded-full peer peer-checked:bg-[#c7b790] transition"></div>
                            <div class="absolute left-0.5 top-0.5 w-4 h-4 bg-white rounded-full transition peer-checked:translate-x-4"></div>
                        </label>
                    </div>
                    @endforeach
                </div>
                <p class="text-xs text-gray-600 mt-4">Disponible próximamente</p>
            </section>

            {{-- Eliminar cuenta --}}
            <section class="bg-[#13161f] border border-red-500/10 rounded-xl p-5 md:p-6">
                <h3 class="text-sm font-medium text-red-400 mb-1">Zona de peligro</h3>
                <p class="text-xs text-gray-500 mb-5">Esta acción es irreversible y eliminará todos tus recordatorios</p>

                <form method="POST" action="#" onsubmit="return confirm('¿Estás seguro? Esta acción no se puede deshacer.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="border border-red-500/30 hover:bg-red-500/10 text-red-400 text-sm px-5 py-2.5 rounded-lg transition opacity-50 cursor-not-allowed" disabled>
                        Eliminar mi cuenta — próximamente
                    </button>
                </form>
            </section>
        </div>
