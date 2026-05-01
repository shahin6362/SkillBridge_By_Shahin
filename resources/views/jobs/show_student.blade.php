<!DOCTYPE html>
<html>
<head>
    @vite(['resources/css/app.css'])
</head>

<body class="bg-gray-100">

<div class="max-w-5xl mx-auto p-6">

    <!-- 🔙 BACK -->
    <a href="{{ route('jobs.index') }}"
       class="text-indigo-600 text-sm font-semibold hover:underline">
        ← Back to Jobs
    </a>

    <!-- 🔥 MAIN CARD -->
    <div class="bg-white rounded-2xl shadow-xl mt-4 overflow-hidden">

        <!-- 🧢 HEADER -->
        <div class="bg-gradient-to-r from-indigo-600 to-indigo-500 text-white p-8">

            <h1 class="text-3xl font-bold">
                {{ $job->title }}
            </h1>

            <p class="mt-2 text-indigo-100">
                {{ $job->company }} • {{ $job->location }}
            </p>

            <!-- TAGS -->
            <div class="mt-4 flex gap-3 flex-wrap">

                <span class="bg-white/20 px-3 py-1 text-xs rounded">
                    {{ ucfirst($job->job_type) }}
                </span>

                @if($job->salary_range)
                <span class="bg-white/20 px-3 py-1 text-xs rounded">
                    💰 {{ $job->salary_range }}
                </span>
                @endif

                @if($job->deadline)
                <span class="bg-white/20 px-3 py-1 text-xs rounded">
                    📅 Deadline: {{ $job->deadline }}
                </span>
                @endif

            </div>
        </div>


        <!-- 📄 BODY -->
        <div class="p-8 space-y-10">

            <!-- 📄 DESCRIPTION -->
            <div class="bg-gray-50 p-6 rounded-xl border">
                <h3 class="text-xl font-bold text-gray-800 mb-6">
                    📄 Job Description
                </h3>

                <div class="space-y-4 text-sm text-gray-700 leading-relaxed">

                    @foreach(explode("\n", $job->description) as $line)
                        @php $line = trim($line); @endphp

                        @if($line)

                            {{-- SECTION HEAD --}}
                            @if(str_contains($line, 'Responsibilities') 
                                || str_contains($line, 'Skills') 
                                || str_contains($line, 'Qualifications') 
                                || str_contains($line, 'Soft Skills'))

                                <h4 class="text-base font-semibold text-indigo-600 border-l-4 border-indigo-500 pl-3 mt-6">
                                    {{ $line }}
                                </h4>

                            {{-- BULLET --}}
                            @elseif(str_starts_with($line, '🔹') || str_starts_with($line, '•'))
                                <div class="flex items-start gap-2 ml-4">
                                    <span class="text-indigo-500 mt-1">●</span>
                                    <span>{{ preg_replace('/^[🔹•]\s*/u', '', $line) }}</span>
                                </div>

                            {{-- KEY VALUE --}}
                            @elseif(str_contains($line, ':'))
                                <p>
                                    <span class="font-semibold text-gray-800">
                                        {{ explode(':', $line)[0] }}:
                                    </span>
                                    {{ explode(':', $line)[1] ?? '' }}
                                </p>

                            {{-- NORMAL --}}
                            @else
                                <p class="ml-2">{{ $line }}</p>

                            @endif

                        @endif
                    @endforeach

                </div>
            </div>


            <!-- 📌 REQUIREMENTS -->
            @if($job->requirements)
            <div class="bg-gray-50 p-6 rounded-xl border">
                <h3 class="text-xl font-bold text-gray-800 mb-6">
                    📌 Requirements
                </h3>

                <div class="space-y-4 text-sm text-gray-700 leading-relaxed">

                    @foreach(explode("\n", $job->requirements) as $line)
                        @php $line = trim($line); @endphp

                        @if($line)

                            @if(str_contains($line, 'Requirements'))
                                <h4 class="text-base font-semibold text-indigo-600 border-l-4 border-indigo-500 pl-3 mt-6">
                                    {{ $line }}
                                </h4>

                            @elseif(str_starts_with($line, '🔹') || str_starts_with($line, '•'))
                                <div class="flex items-start gap-2 ml-4">
                                    <span class="text-indigo-500 mt-1">●</span>
                                    <span>{{ preg_replace('/^[🔹•]\s*/u', '', $line) }}</span>
                                </div>

                            @elseif(str_contains($line, ':'))
                                <p>
                                    <span class="font-semibold text-gray-800">
                                        {{ explode(':', $line)[0] }}:
                                    </span>
                                    {{ explode(':', $line)[1] ?? '' }}
                                </p>

                            @else
                                <p class="ml-2">{{ $line }}</p>

                            @endif

                        @endif
                    @endforeach

                </div>
            </div>
            @endif


            <!-- 🏢 COMPANY -->
            <div class="bg-indigo-50 p-6 rounded-xl border">
                <h4 class="font-semibold text-gray-800 mb-2">
                    🏢 About Company
                </h4>

                <p class="text-sm text-gray-600">
                    {{ $job->company }} is offering an exciting opportunity for talented individuals. Join the team and grow your career in a professional environment.
                </p>
            </div>

        </div>


        <!-- 🚀 FOOTER -->
        <div class="bg-gray-50 p-6 flex flex-col md:flex-row justify-between items-center gap-4">

            <div class="text-sm text-gray-500">
                Posted: {{ $job->created_at->format('d M Y') }}
            </div>

            <a href="{{ route('applications.create', $job->id) }}"
               class="bg-indigo-600 text-white px-6 py-3 rounded-xl font-semibold hover:bg-indigo-700 transition shadow-lg">
                🚀 Apply Now
            </a>

        </div>

    </div>

</div>

</body>
</html>