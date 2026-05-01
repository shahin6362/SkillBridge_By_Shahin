<!DOCTYPE html>
<html>
<head>
    @vite(['resources/css/app.css'])

    <style>
        @keyframes fadeUp {
            from {opacity: 0; transform: translateY(30px);}
            to {opacity: 1; transform: translateY(0);}
        }

        @keyframes slideIn {
            from {opacity: 0; transform: translateX(-40px);}
            to {opacity: 1; transform: translateX(0);}
        }

        .animate-up { animation: fadeUp 0.6s ease forwards; }
        .animate-slide { animation: slideIn 0.7s ease forwards; }
    </style>
</head>

<body class="bg-gray-100">

<div class="flex h-screen overflow-hidden">

    <!-- 🔵 SIDEBAR -->
    <div class="w-64 bg-gradient-to-b from-indigo-800 to-indigo-950 text-white flex flex-col p-6 shadow-2xl animate-slide">

        <h1 class="text-2xl font-bold mb-10">🚀 SkillBridge</h1>

        <nav class="space-y-2 text-sm">
            <a href="{{ route('student.dashboard') }}"
               class="block px-4 py-2 rounded-lg {{ request()->routeIs('student.dashboard') ? 'bg-indigo-600' : 'hover:bg-indigo-600' }}">
                📊 Dashboard
            </a>

            <a href="{{ route('student.profile') }}"
               class="block px-4 py-2 rounded-lg hover:bg-indigo-600">
                👤 My Profile
            </a>

            <a href="{{ route('applications.index') }}"
               class="block px-4 py-2 rounded-lg hover:bg-indigo-600">
                📄 Applications
            </a>

            <a href="{{ route('settings') }}"
               class="block px-4 py-2 rounded-lg hover:bg-indigo-600">
                ⚙ Settings
            </a>
        </nav>

        <div class="mt-auto text-sm opacity-80">
            <p>{{ auth()->user()->name }}</p>
            <p class="text-xs">Student</p>
        </div>

        <form method="POST" action="/logout" class="mt-3">
            @csrf
            <button class="w-full py-2 rounded-lg bg-red-500 hover:bg-red-600">
                Logout
            </button>
        </form>

    </div>

    <!-- ⚪ MAIN -->
    <div class="flex-1 flex flex-col">

        <!-- 🔝 TOPBAR -->
        <div class="bg-white px-8 py-4 flex justify-between items-center shadow-sm">

            <h2 class="text-xl font-semibold text-gray-800">
                Welcome back, {{ auth()->user()->name }} 👋
            </h2>

            <!-- 🔥 SEARCH + AVATAR -->
            <div class="flex items-center gap-3">

                <form method="GET" action="{{ route('student.dashboard') }}" class="flex items-center gap-2">

                    <input type="text" name="search"
                        value="{{ request('search') }}"
                        placeholder="Search jobs..."
                        class="px-4 py-2 border rounded-full text-sm focus:ring-2 focus:ring-indigo-500 w-56">

                    <button class="bg-indigo-600 text-white px-3 py-2 rounded-full text-sm hover:bg-indigo-700">
                        🔍
                    </button>

                </form>

                <a href="{{ route('student.profile.view') }}">
                    @if(auth()->user()->profile_photo)
                        <img src="{{ asset('storage/' . auth()->user()->profile_photo) }}"
                             class="w-10 h-10 rounded-full object-cover border-2 border-indigo-500">
                    @else
                        <div class="w-10 h-10 bg-indigo-600 text-white flex items-center justify-center rounded-full font-bold">
                            {{ strtoupper(substr(auth()->user()->name,0,1)) }}
                        </div>
                    @endif
                </a>

            </div>

        </div>

        <!-- CONTENT -->
        <div class="p-8 overflow-y-auto">

            <!-- 📊 STATS -->
            <div class="grid md:grid-cols-3 gap-6 animate-up">

                <div class="bg-white p-6 rounded-2xl shadow">
                    <h3 class="text-gray-500 text-sm">Applications</h3>
                    <p class="text-4xl font-bold text-indigo-600 mt-2">
                        {{ $applicationsCount ?? 0 }}
                    </p>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow">
                    <h3 class="text-gray-500 text-sm">Jobs Viewed</h3>
                    <p class="text-4xl font-bold text-indigo-600 mt-2">
                        {{ $jobsViewed ?? 0 }}
                    </p>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow">
                    <h3 class="text-gray-500 text-sm">Profile Score</h3>
                    <p class="text-4xl font-bold text-indigo-600 mt-2">
                        {{ $score ?? 0 }}%
                    </p>
                </div>

            </div>

            <!-- 💼 JOBS -->
            <div class="mt-10">

                <h3 class="text-lg font-semibold mb-4 text-gray-700">
                    🎯 Recommended Jobs
                </h3>

                <div class="grid md:grid-cols-2 gap-5">

                    @forelse($jobs as $job)

                    <div class="bg-white p-5 rounded-2xl shadow hover:shadow-xl transition">

                        @if($job->image)
                            <img src="{{ asset('storage/'.$job->image) }}"
                                 class="w-full h-32 object-cover rounded mb-3">
                        @endif

                        <h4 class="font-semibold text-lg text-gray-800">
                            {{ $job->title }}
                        </h4>

                        <p class="text-sm text-gray-500">
                            {{ $job->company }} • {{ $job->location }}
                        </p>

                        <div class="flex justify-between mt-3 text-xs text-gray-500">
                            <span>💼 {{ ucfirst($job->job_type) }}</span>
                            <span>💰 {{ $job->salary_range ?? 'N/A' }}</span>
                        </div>

                        <div class="mt-4 flex justify-between items-center">

                            <a href="{{ route('jobs.show', $job->id) }}"
                               class="bg-gray-100 px-3 py-1 rounded text-sm hover:bg-gray-200">
                                View
                            </a>

                            <a href="{{ route('applications.create', $job->id) }}"
                               class="bg-indigo-600 text-white px-4 py-1 rounded text-sm hover:bg-indigo-700">
                                Apply
                            </a>

                        </div>

                    </div>

                    @empty
                        <div class="bg-white p-6 rounded-xl text-center text-gray-500">
                            🚫 No jobs found
                        </div>
                    @endforelse

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>