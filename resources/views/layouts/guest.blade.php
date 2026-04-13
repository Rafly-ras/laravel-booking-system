<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            body { font-family: 'Inter', sans-serif; }
            .hero-gradient {
                background: linear-gradient(135deg, #1e1b4b 0%, #312e81 50%, #4338ca 100%);
            }
        </style>
    </head>
    <body class="text-gray-900 antialiased bg-slate-50">
        <div class="min-h-screen flex flex-col md:flex-row">
            <!-- Hero Side (Hidden on mobile) -->
            <div class="hidden md:flex md:w-1/2 hero-gradient items-center justify-center p-12 text-white relative overflow-hidden">
                <div class="absolute inset-0 opacity-20">
                    <svg class="h-full w-full" viewBox="0 0 100 100" preserveAspectRatio="none">
                        <path d="M0 100 C 20 0 50 0 100 100 Z" fill="currentColor"></path>
                    </svg>
                </div>
                <div class="relative z-10 max-w-lg">
                    <h1 class="text-5xl font-extrabold tracking-tight mb-6">
                        Reserve Your Space in Seconds.
                    </h1>
                    <p class="text-xl text-indigo-100 font-light leading-relaxed mb-8">
                        The ultimate booking platform for businesses and teams. Manage rooms, resources, and time with effortless precision.
                    </p>
                    <div class="flex items-center gap-4">
                        <div class="h-1 w-12 bg-indigo-400 rounded-full"></div>
                        <span class="text-sm font-semibold uppercase tracking-widest text-indigo-300">Modern Booking System</span>
                    </div>
                </div>
            </div>

            <!-- Form Side -->
            <div class="w-full md:w-1/2 flex items-center justify-center p-6 sm:p-12 bg-white">
                <div class="w-full max-w-md">
                    <div class="mb-10 block md:hidden">
                        <a href="/" class="flex items-center gap-2">
                             <x-application-logo class="w-12 h-12 fill-current text-indigo-600" />
                             <span class="text-2xl font-bold text-gray-800 tracking-tight">BookingSys</span>
                        </a>
                    </div>
                    
                    <div class="space-y-6">
                        {{ $slot }}
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
