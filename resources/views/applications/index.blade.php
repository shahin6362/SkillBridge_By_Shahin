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

<div class="max-w-5xl mx-auto p-8">

    <!-- 🔙 BACK -->
    <a href="{{ route('student.dashboard') }}"
       class="text-indigo-600 text-sm font-semibold hover:underline">
        ← Back to Dashboard
    </a>

    <!-- HEADER -->
    <div class="flex justify-between items-center mt-4 mb-6">

        <h2 class="text-2xl font-bold text-gray-800">
            📄 My Applications
        </h2>

        <!-- ❌ removed $job -->
        <a href="{{ route('jobs.index')}}"
           class="bg-indigo-600 text-white px-5 py-2 rounded-lg hover:bg-indigo-700 transition shadow">
            🔍 Browse Jobs
        </a>

    </div>

    <!-- SUCCESS -->
    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 mb-4 rounded">
            {{ session('success') }}
        </div>
    @endif

    <!-- LIST -->
    <div class="space-y-4">

    @forelse($apps as $app)

        <div class="bg-white p-5 rounded-2xl shadow hover:shadow-xl transition flex justify-between items-center animate-up">

            <!-- LEFT -->
            <div>
                <h3 class="font-semibold text-lg text-gray-800">
                    {{ $app->job_title }}
                </h3>

                <p class="text-sm text-gray-500">
                    {{ $app->company }}
                </p>

                <!-- STATUS -->
                <span class="inline-block mt-2 text-xs px-3 py-1 rounded-full
                    @if($app->status == 'accepted') bg-green-100 text-green-700
                    @elseif($app->status == 'rejected') bg-red-100 text-red-700
                    @else bg-yellow-100 text-yellow-700
                    @endif
                ">
                    {{ ucfirst($app->status ?? 'pending') }}
                </span>

                <!-- CV -->
                @if($app->cv)
                    <div class="mt-2">
                        <a href="{{ asset('storage/' . $app->cv) }}"
                           target="_blank"
                           class="text-indigo-600 text-sm underline">
                            📄 View CV
                        </a>
                    </div>
                @endif
            </div>

            <!-- RIGHT ACTIONS -->
            <div class="flex items-center gap-4">

                <a href="{{ route('applications.edit', $app->id) }}"
                   class="text-blue-600 hover:underline text-sm">
                    Edit
                </a>

                <form method="POST" action="{{ route('applications.destroy', $app->id) }}">
                    @csrf
                    @method('DELETE')
                    <button class="text-red-600 hover:underline text-sm">
                        Delete
                    </button>
                </form>

            </div>

        </div>

    @empty

        <!-- EMPTY STATE -->
        <div class="bg-white p-10 rounded-2xl shadow text-center text-gray-500">
            🚫 No applications yet <br>

            <a href="{{ route('jobs.index') }}"
               class="text-indigo-600 underline mt-2 inline-block">
               Browse jobs & apply
            </a>
        </div>

    @endforelse

    </div>

</div>

</body>
</html>