<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
</head>
<body class="min-h-screen bg-[#0f1117] flex items-center justify-center p-4" style="font-family: 'DM Sans', sans-serif;">

    <div class="w-full max-w-3xl flex rounded-2xl overflow-hidden shadow-2xl">

        {{-- Panel izquierdo: formulario --}}
        <div class="flex-1 bg-[#1a1f2e] p-10 flex flex-col justify-center">

            <h1 class="font-serif text-3xl text-[#e8e3d5] mb-1 tracking-tight" style="font-family: 'DM Serif Display', serif;">
                Mi Aplicación
            </h1>
            <p class="text-sm text-gray-500 font-light mb-10">Bienvenido de vuelta</p>

            <form method="POST" action="{{ route('login') }}">
                @csrf

                {{-- Email --}}
                <div class="mb-5">
                    <label class="block text-[11px] font-medium text-gray-400 uppercase tracking-widest mb-2">
                        Correo electrónico
                    </label>
                    <input
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="tu@correo.com"
                        required autofocus
                        class="w-full bg-white/[0.04] border border-white/10 rounded-lg px-4 py-3 text-sm text-[#e8e3d5] placeholder-gray-600 outline-none focus:border-[#c7b790]/50 focus:bg-white/[0.06] transition"
                    />
                    @error('email')
                        <p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Contraseña --}}
                <div class="mb-5">
                    <label class="block text-[11px] font-medium text-gray-400 uppercase tracking-widest mb-2">
                        Contraseña
                    </label>
                    <input
                        type="password"
                        name="password"
                        placeholder="••••••••"
                        required
                        class="w-full bg-white/[0.04] border border-white/10 rounded-lg px-4 py-3 text-sm text-[#e8e3d5] placeholder-gray-600 outline-none focus:border-[#c7b790]/50 focus:bg-white/[0.06] transition"
                    />
                    @error('password')
                        <p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Recuérdame + Olvidé contraseña --}}
                <div class="flex items-center justify-between mb-6">
                    <label class="flex items-center gap-2 text-xs text-gray-500 cursor-pointer">
                        <input type="checkbox" name="remember" class="accent-[#c7b790] w-3.5 h-3.5" />
                        Recuérdame
                    </label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-xs text-[#c7b790] hover:text-[#d4c4a0] transition">
                            ¿Olvidaste tu contraseña?
                        </a>
                    @endif
                </div>

                {{-- Botón --}}
                <button type="submit"
                    class="w-full bg-[#c7b790] hover:bg-[#d4c4a0] active:scale-[0.99] text-[#0f1117] font-medium text-sm py-3 rounded-lg transition">
                    Iniciar sesión
                </button>
            </form>

            {{-- Registro --}}
            @if (Route::has('register'))
                <div class="mt-6 text-center">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="flex-1 h-px bg-white/[0.06]"></div>
                        <span class="text-[11px] text-gray-600">¿No tienes cuenta?</span>
                        <div class="flex-1 h-px bg-white/[0.06]"></div>
                    </div>
                    <a href="{{ route('register') }}" class="text-xs text-[#c7b790] hover:text-[#d4c4a0] transition">
                        Crear una cuenta nueva
                    </a>
                </div>
            @endif
        </div>

        {{-- Panel derecho: decorativo --}}
        <div class="hidden md:flex w-56 bg-[#13161f] flex-col items-center justify-center gap-6 px-6">
            @foreach ([
                ['icon' => '🛡️', 'title' => 'Seguro', 'desc' => 'Autenticación protegida con Fortify'],
                ['icon' => '⚡', 'title' => 'Rápido', 'desc' => 'Acceso instantáneo a tu cuenta'],
                ['icon' => '📱', 'title' => 'Adaptable', 'desc' => 'Responsive en cualquier dispositivo'],
            ] as $feature)
                <div class="text-center">
                    <div class="w-9 h-9 rounded-xl bg-[#c7b790]/[0.08] border border-[#c7b790]/15 flex items-center justify-center mx-auto mb-2 text-base">
                        {{ $feature['icon'] }}
                    </div>
                    <p class="text-xs font-medium text-gray-300 mb-1">{{ $feature['title'] }}</p>
                    <p class="text-[11px] text-gray-600 leading-relaxed">{{ $feature['desc'] }}</p>
                </div>
                @if (!$loop->last)
                    <div class="w-6 h-px bg-white/[0.06]"></div>
                @endif
            @endforeach
        </div>

    </div>

</body>
</html>
