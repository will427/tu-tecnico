<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Acceso') — {{ config('app.name') }}</title>
    @vite(['resources/css/app.css'])
</head>
<body class="h-full bg-[#F0F4F8]">
    <div class="min-h-screen flex">

        {{-- Panel izquierdo de marca --}}
        <div class="hidden lg:flex lg:w-5/12 bg-[#0D2137] flex-col justify-between p-12 relative overflow-hidden">

            {{-- Círculos decorativos --}}
            <div class="absolute rounded-full pointer-events-none" style="width:420px;height:420px;top:-100px;right:-120px;background:rgba(41,182,246,0.06);"></div>
            <div class="absolute rounded-full pointer-events-none" style="width:260px;height:260px;bottom:60px;left:-80px;background:rgba(41,182,246,0.06);"></div>
            <div class="absolute rounded-full pointer-events-none" style="width:120px;height:120px;top:200px;right:60px;background:rgba(41,182,246,0.04);"></div>

            {{-- Logo --}}
            <div class="relative z-10 flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-lg bg-[#29B6F6] flex items-center justify-center">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="#0D2137" xmlns="http://www.w3.org/2000/svg">
                        <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/>
                    </svg>
                </div>
                <span class="text-white text-xl font-bold tracking-tight">tu<span class="text-[#29B6F6]">Técnico</span></span>
            </div>

            {{-- Mensaje principal --}}
            <div class="relative z-10 space-y-4">
                <h1 class="text-white text-[28px] font-bold leading-tight tracking-tight">
                    Encuentra al<br><span class="text-[#29B6F6]">técnico</span> ideal<br>para el trabajo.
                </h1>
                <p class="text-white/55 text-[15px] leading-relaxed max-w-xs">
                    Conecta con profesionales verificados en plomería, electricidad, pintura y más — todo en un solo lugar.
                </p>
            </div>

            {{-- Estadísticas --}}
            <div class="relative z-10 flex gap-8">
                <div>
                    <div class="text-white text-[22px] font-bold">500+</div>
                    <div class="text-white/45 text-xs mt-0.5">Técnicos</div>
                </div>
                <div>
                    <div class="text-white text-[22px] font-bold">El Salvador</div>
                    <div class="text-white/45 text-xs mt-0.5">Cobertura</div>
                </div>
                <div>
                    <div class="text-white text-[22px] font-bold">4.8★</div>
                    <div class="text-white/45 text-xs mt-0.5">Calificación</div>
                </div>
            </div>
        </div>

        {{-- Panel derecho del formulario --}}
        <div class="flex flex-1 flex-col justify-center px-6 py-12 sm:px-12 lg:px-16 bg-white">
            <div class="lg:hidden mb-8 flex items-center justify-center gap-2.5">
                <div class="w-9 h-9 rounded-lg bg-[#29B6F6] flex items-center justify-center">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="#0D2137" xmlns="http://www.w3.org/2000/svg">
                        <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/>
                    </svg>
                </div>
                <span class="text-xl font-bold text-gray-900 tracking-tight">tu<span class="text-[#29B6F6]">Técnico</span></span>
            </div>

            <div class="w-full max-w-sm mx-auto">
                @yield('form_authentication')
            </div>

            <div class="w-full max-w-sm mx-auto mt-8 text-center text-[11px] text-gray-400">
                Al continuar, aceptas nuestros
                <a href="#" class="underline hover:text-gray-600">Términos de Servicio</a> y
                <a href="#" class="underline hover:text-gray-600">Política de Privacidad</a>.
            </div>
        </div>

    </div>
    <script src="{{ asset('js/auth.js') }}"></script>
</body>
</html>