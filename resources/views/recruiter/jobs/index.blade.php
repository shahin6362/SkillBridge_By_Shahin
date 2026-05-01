<!DOCTYPE html>
<html>
<head>
    @vite(['resources/css/app.css'])

    <style>
        @keyframes fadeUp {
            from {opacity: 0; transform: translateY(20px);}
            to {opacity: 1; transform: translateY(0);}
        }
        .animate-up {
            animation: fadeUp 0.5s ease forwards;
        }
    </style>
</head>

<body class="bg-gray-100">

<div class="max-w-7xl mx-auto p-6 animate-up">

    <!-- 🔝 HEADER -->
    <div class="flex flex-col md:flex-row justify-between items-center gap-4 mb-6">

        <div>
            <h2 class="text-2xl font-bold text-gray-800">
                💼 My Jobs
            </h2>
            <p class="text-sm text-gray-500">
                Manage and track your job postings
            </p>
        </div>

        <a href="{{ route('recruiter.jobs.create') }}"
           class="bg-indigo-600 text-white px-5 py-2 rounded-xl font-semibold shadow hover:bg-indigo-700 transition transform hover:scale-[1.03]">
            + Post New Job
        </a>

    </div>

    <!-- SUCCESS -->
    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 mb-4 rounded-lg shadow">
            {{ session('success') }}
        </div>
    @endif

    <!-- 🔍 SEARCH -->
    <form method="GET" action="{{ route('recruiter.jobs.index') }}" class="mb-6 flex gap-2">
        <input type="text" name="search"
            value="{{ request('search') }}"
            placeholder="Search jobs..."
            class="w-full px-4 py-3 border rounded-xl text-sm focus:ring-2 focus:ring-indigo-500">

        <button
            class="bg-indigo-600 text-white px-4 rounded-xl hover:bg-indigo-700">
            Search
        </button>
    </form>

    <!-- 📊 JOB LIST -->
    <div class="grid md:grid-cols-2 gap-5">

        @forelse($jobs as $job)

        <div class="bg-white p-5 rounded-2xl shadow hover:shadow-xl transition">

            <!-- HEADER -->
            <div class="flex justify-between items-start">

                <div>
                    <h3 class="font-bold text-lg text-gray-800">
                        {{ $job->title }}
                    </h3>

                    <p class="text-sm text-gray-500">
                        {{ $job->company }} • {{ $job->location }}
                    </p>
                </div>

                <!-- STATUS -->
                <span class="px-3 py-1 text-xs rounded-full font-semibold
                    {{ $job->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                    {{ $job->is_active ? 'Active' : 'Paused' }}
                </span>

            </div>

            <!-- META -->
            <div class="flex justify-between items-center mt-4 text-xs text-gray-500">
                <span>📅 Deadline: {{ $job->deadline ?? 'N/A' }}</span>
                <span>🕒 {{ $job->created_at->diffForHumans() }}</span>
            </div>

            <!-- ACTIONS -->
            <div class="mt-5 flex flex-wrap gap-3">

                <!-- ✅ FIXED VIEW -->
                <a href="{{ route('jobs.show', $job->id) }}"
                   class="bg-indigo-50 text-indigo-600 px-4 py-2 rounded-lg text-sm font-semibold hover:bg-indigo-100 transition">
                    👁 View
                </a>

                <!-- EDIT -->
                <a href="{{ route('recruiter.jobs.edit', $job->id) }}"
                   class="bg-blue-50 text-blue-600 px-4 py-2 rounded-lg text-sm font-semibold hover:bg-blue-100 transition">
                    ✏ Edit
                </a>

                <!-- DELETE -->
                <form method="POST" action="{{ route('recruiter.jobs.destroy', $job->id) }}">
                    @csrf
                    @method('DELETE')
                    <button
                        class="bg-red-50 text-red-600 px-4 py-2 rounded-lg text-sm font-semibold hover:bg-red-100 transition">
                        🗑 Delete
                    </button>
                </form>

            </div>

        </div>

        @empty
            <div class="col-span-2 bg-white p-10 rounded-2xl shadow text-center text-gray-500">
                🚫 No jobs posted yet
            </div>
        @endforelse

    </div>

    <!-- 📄 PAGINATION (SEARCH FIXED) -->
    <div class="mt-8 flex justify-center">
        {{ $jobs->appends(request()->query())->links() }}
    </div>

    <!-- 🔙 BACK -->
    <div class="mt-8 flex justify-center">
        <a href="{{ route('recruiter.dashboard') }}"
           class="flex items-center gap-2 bg-white px-6 py-3 rounded-xl shadow hover:shadow-md text-gray-700 font-semibold transition">
            ⬅ Back to Dashboard
        </a>
    </div>

</div>

</body>
</html>