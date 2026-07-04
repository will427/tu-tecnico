@extends('layouts.authTemplate')

@section('title', 'Regístrate')

@section('form_authentication')
    <div class="space-y-8">
        <div>
            <h2 class="text-2xl font-bold text-[#0D2137]">Crea tu cuenta</h2>
            <p class="mt-2 text-sm text-gray-500">
                ¿Ya tienes cuenta?
                <a href="{{ route('auth.login') }}" class="font-medium text-[#29B6F6] hover:text-[#0D8FD4]">
                    Inicia sesión
                </a>
            </p>
        </div>

        <form id="formRegister" method="POST" action="{{ route('auth.registrarse') }}" class="space-y-5">
            @csrf

            {{-- Selector de rol --}}
            <div>
                <p class="block text-sm font-semibold text-gray-700 mb-2">Soy</p>
                <div id="userTypeBtns" class="grid grid-cols-2 gap-3">
                    <label class="cursor-pointer">
                        <input type="radio" name="role" value="client" class="peer sr-only" checked>
                        <div class="rounded-lg border-[1.5px] border-gray-200 bg-gray-50 p-3 text-center peer-checked:border-[#29B6F6] peer-checked:bg-[#EBF8FF]">
                            <span class="text-sm font-semibold text-gray-600 peer-checked:text-[#0D2137]">Cliente</span>
                        </div>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="role" value="technician" class="peer sr-only">
                        <div class="rounded-lg border-[1.5px] border-gray-200 bg-gray-50 p-3 text-center peer-checked:border-[#29B6F6] peer-checked:bg-[#EBF8FF]">
                            <span class="text-sm font-semibold text-gray-600 peer-checked:text-[#0D2137]">Técnico</span>
                        </div>
                    </label>
                </div>
            </div>

            {{-- Nombre --}}
            <div>
                <label for="name" class="block text-sm font-semibold text-gray-700">
                    Nombre completo
                </label>
                <div class="mt-1.5">
                    <input
                        id="name"
                        name="name"
                        type="text"
                        autocomplete="name"
                        required
                        value="{{ old('name') }}"
                        placeholder="Juan García"
                        class="block w-full rounded-lg border-[1.5px] border-gray-200 bg-gray-50 px-4 py-3 text-sm text-gray-900 placeholder-gray-400 focus:border-[#29B6F6] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#29B6F6]/20"
                    >
                </div>
                <p id="errorName" class = "text-red-500"></p>
            </div>

            {{-- Email --}}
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
                </div>
                <p id="errorEmail" class="text-red-500"></p>
            </div>

            {{-- Contraseña --}}
            <div>
                <label for="password" class="block text-sm font-semibold text-gray-700">
                    Contraseña
                </label>
                <div class="mt-1.5">
                    <input
                        id="password"
                        name="password"
                        type="password"
                        autocomplete="new-password"
                        required
                        placeholder="Al menos 8 caracteres"
                        class="block w-full rounded-lg border-[1.5px] border-gray-200 bg-gray-50 px-4 py-3 text-sm text-gray-900 placeholder-gray-400 focus:border-[#29B6F6] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#29B6F6]/20"
                    >
                </div>
                <p id="errorPassword" class="text-red-500"></p>
            </div>

            {{-- Confirmar contraseña --}}
            <div>
                <label for="password_confirmation" class="block text-sm font-semibold text-gray-700">
                    Confirmar contraseña
                </label>
                <div class="mt-1.5">
                    <input
                        id="password_confirmation"
                        name="password_confirmation"
                        type="password"
                        autocomplete="new-password"
                        required
                        placeholder="••••••••"
                        class="block w-full rounded-lg border-[1.5px] border-gray-200 bg-gray-50 px-4 py-3 text-sm text-gray-900 placeholder-gray-400 focus:border-[#29B6F6] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#29B6F6]/20"
                    >
                </div>
                <p id="errorPasswordConfirm" class="text-red-500"></p>

            </div>

            <button
                type="button"
                id="registrarBtn"
                onclick="registrarse()"
                class="w-full rounded-lg bg-[#0D2137] px-4 py-3 text-sm font-semibold text-white hover:bg-[#162d49] focus:outline-none focus:ring-2 focus:ring-[#29B6F6] focus:ring-offset-2 transition-colors duration-150"
            >
                Crear cuenta
            </button>
        </form>
    </div>
@endsection
