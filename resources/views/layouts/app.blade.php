<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'SkillBridge') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100">

    <!-- 🔝 NAVBAR -->
    <nav class="bg-white shadow-md px-6 py-4 flex justify-between items-center">

        <!-- 🔥 LOGO -->
        <a href="{{ route('dashboard') }}"
           class="text-xl font-bold text-indigo-600 hover:opacity-80 transition">
            SkillBridge
        </a>

        <!-- RIGHT SIDE -->
        <div class="flex items-center gap-4">

            @auth

                <!-- 👤 USER INFO -->
                <div class="flex items-center gap-3">

                    <!-- PROFILE IMAGE -->
                    <img src="{{ auth()->user()->profile_photo 
                        ? asset('storage/'.auth()->user()->profile_photo) 
                        : 'https://ui-avatars.com/api/?name='.auth()->user()->name }}"
                         class="w-9 h-9 rounded-full object-cover border">

                    <div class="hidden sm:block">
                        <p class="text-sm font-semibold text-gray-700">
                            {{ auth()->user()->name }}
                        </p>
                        <p class="text-xs text-gray-500">
                            {{ auth()->user()->role ?? 'User' }}
                        </p>
                    </div>
                </div>

                <!-- LOGOUT -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button
                        class="bg-red-500 text-white px-3 py-1.5 rounded-lg text-sm hover:bg-red-600 transition">
                        Logout
                    </button>
                </form>

            @endauth

        </div>

    </nav>


    <!-- 🔥 PAGE CONTENT -->
    <main class="p-6">
        @yield('content')
    </main>

</body>
</html>