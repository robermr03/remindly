<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear cuenta</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
</head>
<body class="min-h-screen bg-[#0f1117] flex items-center justify-center p-4" style="font-family: 'DM Sans', sans-serif;">

    <div class="w-full max-w-md bg-[#1a1f2e] rounded-2xl shadow-2xl p-10">

        <h1 class="text-3xl text-[#e8e3d5] mb-1 tracking-tight" style="font-family: 'DM Serif Display', serif;">
            Crear cuenta
        </h1>
        <p class="text-sm text-gray-500 font-light mb-8">Únete en menos de un minuto</p>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            {{-- Nombre --}}
            <div class="mb-5">
                <label class="block text-[11px] font-medium text-gray-400 uppercase tracking-widest mb-2">Nombre</label>
                <input
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Tu nombre"
                    required autofocus
                    class="w-full bg-white/[0.04] border border-white/10 rounded-lg px-4 py-3 text-sm text-[#e8e3d5] placeholder-gray-600 outline-none focus:border-[#c7b790]/50 focus:bg-white/[0.06] transition"
                />
                @error('name')
                    <p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>
                @enderror
            </div>

            {{-- Email --}}
            <div class="mb-5">
                <label class="block text-[11px] font-medium text-gray-400 uppercase tracking-widest mb-2">Correo electrónico</label>
                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="tu@correo.com"
                    required
                    class="w-full bg-white/[0.04] border border-white/10 rounded-lg px-4 py-3 text-sm text-[#e8e3d5] placeholder-gray-600 outline-none focus:border-[#c7b790]/50 focus:bg-white/[0.06] transition"
                />
                @error('email')
                    <p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>
                @enderror
            </div>

            {{-- Contraseña --}}
            <div class="mb-5">
                <label class="block text-[11px] font-medium text-gray-400 uppercase tracking-widest mb-2">Contraseña</label>
                <input
                    type="password"
                    name="password"
                    placeholder="Mínimo 8 caracteres"
                    required
                    class="w-full bg-white/[0.04] border border-white/10 rounded-lg px-4 py-3 text-sm text-[#e8e3d5] placeholder-gray-600 outline-none focus:border-[#c7b790]/50 focus:bg-white/[0.06] transition"
                />
                @error('password')
                    <p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>
                @enderror
            </div>

            {{-- Confirmar contraseña --}}
            <div class="mb-7">
                <label class="block text-[11px] font-medium text-gray-400 uppercase tracking-widest mb-2">Confirmar contraseña</label>
                <input
                    type="password"
                    name="password_confirmation"
                    placeholder="Repite la contraseña"
                    required
                    class="w-full bg-white/[0.04] border border-white/10 rounded-lg px-4 py-3 text-sm text-[#e8e3d5] placeholder-gray-600 outline-none focus:border-[#c7b790]/50 focus:bg-white/[0.06] transition"
                />
            </div>

            {{-- Botón --}}
            <button type="submit"
                class="w-full bg-[#c7b790] hover:bg-[#d4c4a0] active:scale-[0.99] text-[#0f1117] font-medium text-sm py-3 rounded-lg transition">
                Crear cuenta
            </button>
        </form>

        {{-- Login --}}
        <div class="mt-6 text-center">
            <div class="flex items-center gap-3 mb-4">
                <div class="flex-1 h-px bg-white/[0.06]"></div>
                <span class="text-[11px] text-gray-600">¿Ya tienes cuenta?</span>
                <div class="flex-1 h-px bg-white/[0.06]"></div>
            </div>
            <a href="{{ route('login') }}" class="text-xs text-[#c7b790] hover:text-[#d4c4a0] transition">
                Iniciar sesión
            </a>
        </div>

    </div>

</body>
</html>
