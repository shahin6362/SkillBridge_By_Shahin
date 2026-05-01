<div class="max-w-5xl mx-auto bg-white rounded-3xl shadow-2xl overflow-hidden">

    <!-- 🔝 HEADER -->
    <div class="p-8 border-b">

        <h1 class="text-3xl font-bold text-gray-800">
            {{ $job->title }}
        </h1>

        <p class="text-gray-500 mt-2">
            {{ $job->company }} • {{ $job->location }}
        </p>

        <!-- META BADGES -->
        <div class="flex flex-wrap gap-3 mt-4 text-sm">

            <span class="bg-indigo-50 text-indigo-600 px-3 py-1 rounded-full font-semibold">
                💼 {{ ucfirst($job->job_type) }}
            </span>

            <span class="bg-green-50 text-green-600 px-3 py-1 rounded-full font-semibold">
                💰 {{ $job->salary_range ?? 'Not specified' }}
            </span>

            <span class="bg-yellow-50 text-yellow-600 px-3 py-1 rounded-full font-semibold">
                📅 {{ $job->deadline ?? 'No deadline' }}
            </span>

        </div>

    </div>

    <!-- 🖼 IMAGE -->
    @if($job->image)
    <div>
        <img src="{{ asset('storage/'.$job->image) }}"
             class="w-full h-72 object-cover">
    </div>
    @endif

    <!-- 📄 CONTENT -->
    <div class="p-8 space-y-8">

        <!-- DESCRIPTION -->
        <div>
            <h3 class="text-xl font-semibold text-gray-800 mb-3 border-b pb-2">
                📄 Job Description
            </h3>

            <div class="space-y-2 text-gray-700 text-sm leading-relaxed">
                @foreach(explode("\n", $job->description) as $line)
                    @if(trim($line))
                        <p>• {{ $line }}</p>
                    @endif
                @endforeach
            </div>
        </div>

        <!-- REQUIREMENTS -->
        @if($job->requirements)
        <div>
            <h3 class="text-xl font-semibold text-gray-800 mb-3 border-b pb-2">
                📌 Requirements
            </h3>

            <div class="grid gap-2">
                @foreach(explode("\n", $job->requirements) as $req)
                    @if(trim($req))
                        <div class="bg-gray-50 border px-4 py-2 rounded-lg text-sm hover:bg-indigo-50 transition">
                            ✔ {{ $req }}
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
        @endif

    </div>

    <!-- 🔥 STICKY ACTION BAR -->
    <div class="sticky bottom-0 bg-white border-t p-6 flex justify-between items-center">

        <div class="text-sm text-gray-500">
            Posted: {{ $job->created_at->format('d M Y') }}
        </div>

        <a href="{{ route('applications.create', app()) }}"
           class="bg-indigo-600 text-white px-8 py-3 rounded-xl font-semibold shadow-lg hover:bg-indigo-700 transition transform hover:scale-105">
            🚀 Apply Now
        </a>

    </div>

</div>