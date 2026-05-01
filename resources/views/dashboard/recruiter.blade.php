<!DOCTYPE html>
<html>
<head>
    @vite(['resources/css/app.css'])

    <style>
        body {
            background: linear-gradient(135deg, #0f172a, #1e293b);
        }

        .glass {
            background: rgba(255,255,255,0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.08);
        }

        .hover-glow:hover {
            box-shadow: 0 0 25px rgba(99,102,241,0.4);
            transform: translateY(-3px);
        }
    </style>
</head>

<body class="text-white">

<div class="flex h-screen overflow-hidden">

    <!-- 🔥 SIDEBAR -->
    <div class="w-64 glass p-6 flex flex-col">

        <h1 class="text-2xl font-bold mb-10 text-indigo-400">
            ⚡ Recruiter Core
        </h1>

        <nav class="space-y-3 text-sm">

            <a href="{{ route('recruiter.dashboard') }}"
               class="block px-4 py-2 rounded-lg {{ request()->routeIs('recruiter.dashboard') ? 'bg-indigo-600' : 'hover:bg-indigo-600/30' }}">
                📊 Overview
            </a>

            <a href="{{ route('recruiter.jobs.create') }}"
               class="block px-4 py-2 rounded-lg hover:bg-indigo-600/30">
                🚀 Post Job
            </a>

            <a href="{{ route('recruiter.jobs.index') }}"
               class="block px-4 py-2 rounded-lg hover:bg-indigo-600/30">
                📂 Job Manager
            </a>

            <a href="{{ route('recruiter.applications.index') }}"
               class="block px-4 py-2 rounded-lg hover:bg-indigo-600/30">
                📥 Applications
            </a>

        </nav>

        <!-- USER -->
        <div class="mt-auto text-sm text-gray-400">
            <p>{{ auth()->user()->name }}</p>
            <p class="text-xs">Recruiter Panel</p>
        </div>

        <!-- LOGOUT -->
        <form method="POST" action="{{ route('logout') }}" class="mt-3">
            @csrf
            <button class="w-full py-2 bg-red-500 rounded-lg hover:bg-red-600">
                Logout
            </button>
        </form>

    </div>

    <!-- 🔥 MAIN -->
    <div class="flex-1 p-8 overflow-y-auto">

        <!-- TOP -->
        <div class="flex justify-between items-center mb-8">

            <h2 class="text-3xl font-bold">
                Dashboard ⚡
            </h2>

            <div class="text-gray-400">
                Hiring Control Center
            </div>

        </div>

        <!-- 🔥 STATS GRID (CLICKABLE) -->
        <div class="grid md:grid-cols-3 gap-6 mb-10">

            <!-- TOTAL JOBS -->
            <a href="{{ route('recruiter.jobs.index') }}"
               class="glass p-6 rounded-xl hover-glow block">

                <h3 class="text-gray-400 text-sm">Total Jobs</h3>
                <p class="text-4xl font-bold text-indigo-400 mt-2">
                    {{ $jobsCount }}
                </p>
            </a>

            <!-- APPLICATIONS -->
            <a href="{{ route('recruiter.applications.index') }}"
               class="glass p-6 rounded-xl hover-glow block">

                <h3 class="text-gray-400 text-sm">Applications</h3>
                <p class="text-4xl font-bold text-purple-400 mt-2">
                    {{ $applicationsCount }}
                </p>
            </a>

            <!-- ACTIVE JOBS -->
            <a href="{{ route('recruiter.jobs.index', ['active' => 1]) }}"
               class="glass p-6 rounded-xl hover-glow block">

                <h3 class="text-gray-400 text-sm">Active Jobs</h3>
                <p class="text-4xl font-bold text-green-400 mt-2">
                    {{ $jobs->where('is_active', true)->count() }}
                </p>
            </a>

        </div>

        <!-- 🔥 JOB MANAGEMENT -->
        <div class="glass p-6 rounded-xl">

            <div class="flex justify-between items-center mb-6">

                <h3 class="text-xl font-semibold">
                    🎯 Job Pipeline
                </h3>

                <a href="{{ route('recruiter.jobs.create') }}"
                   class="bg-indigo-600 px-4 py-2 rounded-lg hover:bg-indigo-700">
                    + New Job
                </a>

            </div>

            <div class="space-y-4">

                @forelse($jobs as $job)

                <div class="glass p-4 rounded-lg flex justify-between items-center hover-glow">

                    <div>
                        <h4 class="font-semibold text-lg">
                            {{ $job->title }}
                        </h4>

                        <p class="text-gray-400 text-sm">
                            {{ $job->company }} • {{ $job->location }}
                        </p>

                        <p class="text-xs text-gray-500 mt-1">
                            {{ ucfirst($job->job_type) }} • {{ $job->salary_range }}
                        </p>
                    </div>

                    <div class="flex gap-4 items-center">

                        <a href="{{ route('recruiter.jobs.edit', $job->id) }}"
                           class="text-blue-400 hover:underline">
                            Edit
                        </a>

                        <a href="{{ route('recruiter.jobs.applicants', $job->id) }}"
                           class="text-indigo-400 hover:underline">
                            Applicants
                        </a>

                        <form method="POST" action="{{ route('recruiter.jobs.destroy', $job->id) }}">
                            @csrf @method('DELETE')
                            <button class="text-red-400 hover:underline">
                                Delete
                            </button>
                        </form>

                    </div>

                </div>

                @empty
                    <p class="text-gray-400 text-center">
                        🚫 No jobs posted yet
                    </p>
                @endforelse

            </div>

        </div>

    </div>

</div>

</body>
</html>