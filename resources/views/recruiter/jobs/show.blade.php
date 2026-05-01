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

<div class="max-w-6xl mx-auto p-6 animate-up">

    <!-- 🔙 NAV -->
    <div class="flex justify-between items-center mb-6">

        {{-- 🔥 ROLE BASED BACK --}}
        @auth
            @if(auth()->user()->role === 'recruiter')
                <a href="{{ route('recruiter.jobs.index') }}"
                   class="text-indigo-600 font-semibold hover:underline">
                    ← Back to Jobs
                </a>
            @else
                <a href="{{ route('recruiter.jobs.index') }}"
                   class="text-indigo-600 font-semibold hover:underline">
                    ← Back
                </a>
            @endif
        @endauth

        <!-- ACTION BUTTONS (RECRUITER ONLY) -->
        @auth
        @if(auth()->user()->role === 'recruiter')
        <div class="flex gap-3">

            <a href="{{ route('recruiter.jobs.edit', $job->id) }}"
               class="bg-blue-500 text-white px-4 py-2 rounded-lg text-sm font-semibold shadow hover:bg-blue-600 transition">
                ✏ Edit
            </a>

            <form method="POST" action="{{ route('recruiter.jobs.destroy', $job->id) }}">
                @csrf
                @method('DELETE')
                <button class="bg-red-500 text-white px-4 py-2 rounded-lg text-sm font-semibold shadow hover:bg-red-600 transition">
                    🗑 Delete
                </button>
            </form>

        </div>
        @endif
        @endauth
    </div>

    <!-- 🔥 MAIN CARD -->
    <div class="bg-white rounded-2xl shadow-xl p-8">

        <!-- HEADER -->
        <div class="flex justify-between items-start gap-4">

            <div>
                <h1 class="text-3xl font-bold text-gray-800">
                    {{ $job->title }}
                </h1>

                <p class="text-gray-500 mt-1 text-sm">
                    {{ $job->company }} • {{ $job->location }}
                </p>
            </div>

            <!-- STATUS -->
            <span class="px-4 py-1 rounded-full text-xs font-semibold
                {{ $job->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                {{ $job->is_active ? 'Active' : 'Paused' }}
            </span>

        </div>

        <!-- IMAGE -->
        @if($job->image)
        <div class="mt-6">
            <img src="{{ asset('storage/'.$job->image) }}"
                 class="w-full h-72 object-cover rounded-xl shadow-md">
        </div>
        @endif

        <!-- 📊 INFO -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-8">

            <div class="bg-indigo-50 p-5 rounded-xl text-center">
                <p class="text-xs text-gray-500">Job Type</p>
                <p class="font-bold text-indigo-600 mt-1">
                    {{ ucfirst($job->job_type) }}
                </p>
            </div>

            <div class="bg-green-50 p-5 rounded-xl text-center">
                <p class="text-xs text-gray-500">Salary</p>
                <p class="font-bold text-green-600 mt-1">
                    {{ $job->salary_range ?? 'N/A' }}
                </p>
            </div>

            <div class="bg-yellow-50 p-5 rounded-xl text-center">
                <p class="text-xs text-gray-500">Deadline</p>
                <p class="font-bold text-yellow-600 mt-1">
                    {{ $job->deadline ?? 'N/A' }}
                </p>
            </div>

            <div class="bg-gray-50 p-5 rounded-xl text-center">
                <p class="text-xs text-gray-500">Views</p>
                <p class="font-bold text-gray-700 mt-1">
                    {{ $viewsCount ?? 0 }}
                </p>
            </div>

        </div>

        <!-- DESCRIPTION -->
        <div class="mt-10">
            <h3 class="text-xl font-semibold mb-3 border-b pb-2">📄 Job Description</h3>

            @foreach(explode("\n", $job->description) as $line)
                @if(trim($line))
                    <p class="text-sm text-gray-700">• {{ $line }}</p>
                @endif
            @endforeach
        </div>

        <!-- REQUIREMENTS -->
        @if($job->requirements)
        <div class="mt-10">
            <h3 class="text-xl font-semibold mb-3 border-b pb-2">📌 Requirements</h3>

            @foreach(explode("\n", $job->requirements) as $req)
                @if(trim($req))
                    <div class="bg-gray-50 border px-4 py-2 rounded-lg text-sm mb-2">
                        ✔ {{ $req }}
                    </div>
                @endif
            @endforeach
        </div>
        @endif

        <!-- 🔥 ACTION PANEL -->
        <div class="mt-10 border-t pt-6 flex flex-col md:flex-row justify-between items-center gap-4">

            <div class="text-sm text-gray-500">
                Posted: {{ $job->created_at->format('d M Y') }}
            </div>

            <div class="flex gap-3 flex-wrap">

                <!-- 🔥 APPLY BUTTON (STUDENT ONLY) -->
                @auth
                @if(auth()->user()->role === 'student')

                    @php
                        $applied = \App\Models\Application::where('user_id', auth()->id())
                                    ->where('job_id', $job->id)
                                    ->exists();
                    @endphp

                    @if($applied)
                        <button class="bg-gray-400 text-white px-5 py-2 rounded-lg text-sm font-semibold cursor-not-allowed">
                            ✅ Already Applied
                        </button>
                    @else
                        <a href="{{ route('applications.create', app()) }}"
                           class="bg-green-600 text-white px-5 py-2 rounded-lg text-sm font-semibold shadow hover:bg-green-700 transition">
                            🚀 Apply Now
                        </a>
                    @endif

                @endif
                @endauth

                <!-- RECRUITER BUTTONS -->
                @auth
                @if(auth()->user()->role === 'recruiter')

                    <a href="{{ route('recruiter.jobs.applicants', $job->id) }}"
                       class="bg-indigo-600 text-white px-5 py-2 rounded-lg text-sm font-semibold shadow hover:bg-indigo-700 transition">
                        📊 Applicants
                    </a>

                    <form method="POST" action="{{ route('recruiter.jobs.toggle', $job->id) }}">
                        @csrf
                        <button
                            class="px-5 py-2 rounded-lg text-sm font-semibold shadow transition
                            {{ $job->is_active ? 'bg-gray-200' : 'bg-green-500 text-white' }}">
                            {{ $job->is_active ? '⏸ Pause' : '▶ Activate' }}
                        </button>
                    </form>

                @endif
                @endauth

            </div>

        </div>

    </div>

</div>

</body>
</html>