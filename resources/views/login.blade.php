@extends('layouts.authTemplate')

@section('title', 'Iniciar sesión')

@section('form_authentication')
    <div class="space-y-8">
        <div>
            <h2 class="text-2xl font-bold text-[#0D2137]">Bienvenido de nuevo</h2>
            <p class="mt-2 text-sm text-gray-500">
                ¿No tienes cuenta?
                <a href="{{ route('auth.register') }}" class="font-medium text-[#29B6F6] hover:text-[#0D8FD4]">
                    Regístrate gratis
                </a>
            </p>
        </div>

        <form method="POST" id="formLogin" action="{{ route('auth.iniciarSesion') }}" class="space-y-5">
            @csrf

            <div>
                <label for="email" class="block text-sm font-semibold text-gray-700">
                    Correo electrónico
                </label>
                <div class="mt-1.5">
                    <input
                        id="email"
                        name="email"
                        type="email"
                        autocomplete="email"
                        required
                        value="{{ old('email') }}"
                        placeholder="tu@correo.com"
                        class="block w-full rounded-lg border-[1.5px] border-gray-200 bg-gray-50 px-4 py-3 text-sm text-gray-900 placeholder-gray-400 focus:border-[#29B6F6] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#29B6F6]/20"
                    >
                    <p id="errorEmail" class="text-red-500"></p>
                </div>
            </div>

            <div>
                <div class="flex items-center justify-between">
                    <label for="password" class="block text-sm font-semibold text-gray-700">
                        Contraseña
                    </label>
                    <a href="#" class="text-xs font-medium text-[#29B6F6] hover:text-[#0D8FD4]">
                        ¿Olvidaste tu contraseña?
                    </a>
                </div>
                <div class="mt-1.5">
                    <input
                        id="password"
                        name="password"
                        type="password"
                        autocomplete="current-password"
                        required
                        placeholder="••••••••"
                        class="block w-full rounded-lg border-[1.5px] border-gray-200 bg-gray-50 px-4 py-3 text-sm text-gray-900 placeholder-gray-400 focus:border-[#29B6F6] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#29B6F6]/20"
                    >
                    <p id="errorPassword" class="text-red-500"></p>
                </div>
            </div>

            <div class="flex items-center">
                <input
                    id="remember"
                    name="remember"
                    type="checkbox"
                    class="h-4 w-4 rounded border-gray-300 text-[#29B6F6] focus:ring-[#29B6F6]"
                >
                <label for="remember" class="ml-2 text-sm text-gray-600">
                    Mantener sesión iniciada
                </label>
            </div>

            <button
                type="button" onclick="iniciarSesion()"
                class="w-full rounded-lg bg-[#0D2137] px-4 py-3 text-sm font-semibold text-white hover:bg-[#162d49] focus:outline-none focus:ring-2 focus:ring-[#29B6F6] focus:ring-offset-2 transition-colors duration-150"
            >
                Iniciar sesión
            </button>
            <p id="loginCredencials" class="text-red-500"></p>
        </form>
    </div>
@endsection