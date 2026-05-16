<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'CRM') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-[#1C2833] antialiased bg-white">
        <div class="min-h-screen flex">
            <!-- Left Side: Visual/Brand (Hidden on mobile) -->
            <div class="hidden lg:flex lg:w-1/2 flex-col justify-center p-12 text-white relative overflow-hidden" 
                 style="background: linear-gradient(135deg, #1E3A5F 0%, #2E86C1 100%);">
                
                <!-- Abstract Design Elements -->
                <div class="absolute top-0 right-0 -mt-20 -mr-20 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
                <div class="absolute bottom-0 left-0 -mb-20 -ml-20 w-96 h-96 bg-blue-400/20 rounded-full blur-3xl"></div>

                <div class="absolute top-12 left-12 z-10">
                    <div class="flex items-center gap-3">
                        <span class="text-3xl font-black tracking-tight uppercase">CRM</span>
                    </div>
                </div>

                <div class="relative z-10">
                    <h2 class="text-5xl font-black leading-tight mb-6">Manage your business <br> with intelligence.</h2>
                    <p class="text-xl text-blue-100 font-medium max-w-md">Streamline your client relationships, track deals, and log interactions with our advanced CRM solution.</p>
                </div>


            </div>

            <!-- Right Side: Login Form -->
            <div class="w-full lg:w-1/2 flex items-center justify-center p-8 sm:p-12 lg:p-20 bg-white">
                <div class="max-w-md w-full">
                    <div class="lg:hidden flex justify-center mb-10">
                        <div class="flex items-center gap-3">
                            <span class="text-2xl font-black text-gray-900 tracking-tight">CRM</span>
                        </div>
                    </div>

                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
