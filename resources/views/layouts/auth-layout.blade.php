{{-- FILE: resources/views/layouts/auth-layout.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') Sistem Perkhidmatan Perundingan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate" />
    <meta http-equiv="Pragma" content="no-cache" />
    <meta http-equiv="Expires" content="0" />

    <!-- Add this line -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body class="bg-white">
    <!-- Centering Container -->
    <div class="min-h-screen flex items-center justify-center p-4">
        <!-- Main Frame -->
        <div class="flex flex-col md:flex-row w-full max-w-4xl rounded-2xl shadow-2xl overflow-hidden">
            <!-- Left Side: Logo and Branding -->
            <div class="w-full md:w-1/2 bg-gradient-to-br from-blue-700 via-indigo-600 to-purple-800 flex flex-col justify-center items-center p-8 text-white relative overflow-hidden">
                <div class="w-full max-w-md text-center z-10">
                    <!-- Logo Box -->
                    <div class="bg-white/10 backdrop-blur-sm border border-white/20 rounded-xl p-8 relative">
                        <!-- New Formal SP Logo SVG -->
                                           	<div class="relative w-64 lg:w-80 h-auto mb-4">
                    @if(file_exists(public_path('images/auth_character.png')))
                        <img src="{{ asset('images/auth_character.png') }}" alt="Character" class="w-full h-auto drop-shadow-2xl">
                    @else
                        <!-- Fallback Placeholder SVG/Illustration -->
                        <div class="w-full aspect-square flex items-center justify-center opacity-30">
                            <svg class="h-48 w-48 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="0.5" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                    @endif
                </div>
                                            </div>
                    
                                    </div>
            </div>

            <!-- Right Side: Dynamic Content -->
            <div class="w-full md:w-1/2 bg-[#111827] flex justify-center items-center p-8">
                <div class="w-full max-w-sm">
                    @yield('content')
                </div>
            </div>
        </div>
    </div>
    @yield('scripts')
</body>
</html>
