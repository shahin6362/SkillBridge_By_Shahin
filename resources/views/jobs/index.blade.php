<!DOCTYPE html>
<html>
<head>
    @vite(['resources/css/app.css'])
</head>

<body class="bg-gray-100">

<div class="max-w-7xl mx-auto p-6">

    <!-- 🔙 BACK -->
    <a href="{{ route('student.dashboard') }}"
       class="text-indigo-600 text-sm font-semibold hover:underline">
        ← Back to Dashboard
    </a>

    <!-- 🔝 HEADER -->
    <div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4 mt-4">

        <div>
            <h2 class="text-3xl font-bold text-gray-800">
                💼 Browse Jobs
            </h2>
            <p class="text-sm text-gray-500">
                Find your next opportunity
            </p>
        </div>

        <!-- 🔍 SEARCH (WORKING) -->
        <form method="GET" action="{{ route('jobs.index') }}" class="flex gap-2 w-full md:w-auto">
            <input type="text" name="search"
                value="{{ request('search') }}"
                placeholder="Search jobs..."
                class="px-4 py-2 border rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 w-full md:w-72">

            <button
                class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-indigo-700 transition">
                Search
            </button>
        </form>
    </div>


    <!-- 🔥 JOB GRID -->
    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">

        @forelse($jobs as $job)

        <div class="bg-white p-6 rounded-2xl shadow hover:shadow-xl transition duration-300 flex flex-col justify-between">

            <!-- TOP -->
            <div>
                <h3 class="text-lg font-semibold text-gray-800">
                    {{ $job->title }}
                </h3>

                <p class="text-sm text-gray-500 mt-1">
                    {{ $job->company }} • {{ $job->location }}
                </p>

                <!-- TAGS -->
                <div class="flex gap-2 mt-3 flex-wrap">

                    <span class="text-xs bg-indigo-100 text-indigo-600 px-2 py-1 rounded">
                        {{ ucfirst($job->job_type) }}
                    </span>

                    @if($job->salary_range)
                        <span class="text-xs bg-green-100 text-green-600 px-2 py-1 rounded">
                            💰 {{ $job->salary_range }}
                        </span>
                    @endif

                </div>

                <!-- DESCRIPTION -->
                <p class="text-sm text-gray-600 mt-3">
                    {{ \Illuminate\Support\Str::limit($job->description, 100) }}
                </p>
            </div>

            <!-- BOTTOM -->
            <div class="mt-5 flex justify-between items-center">

                <span class="text-xs text-gray-400">
                    📅 {{ $job->deadline ?? 'No deadline' }}
                </span>

                <a href="{{ route('jobs.show', $job->id) }}"
                   class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-indigo-700 transition">
                    View →
                </a>

            </div>

        </div>

        @empty

        <div class="col-span-full bg-white p-10 rounded-2xl shadow text-center text-gray-500">
            🚫 No jobs available right now
        </div>

        @endforelse

    </div>

    <!-- 📄 PAGINATION -->
    <div class="mt-10 flex justify-center">
        {{ $jobs->links() }}
    </div>

    

</div>

</body>
</html>