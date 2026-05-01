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
            animation: fadeUp 0.6s ease forwards;
        }
    </style>
</head>

<body class="bg-gray-100">

<div class="max-w-5xl mx-auto mt-10 space-y-6 animate-up">

    <!-- 🔙 BACK -->
    <a href="{{ route('student.dashboard') }}"
       class="text-indigo-600 font-semibold hover:underline">
        ← Back to Dashboard
    </a>

    <!-- 👤 PROFILE HEADER -->
    <div class="bg-white p-6 rounded-2xl shadow flex items-center gap-6">

        <!-- IMAGE -->
        @if(auth()->user()->profile_photo)
            <img src="{{ asset('storage/' . auth()->user()->profile_photo) }}"
                 class="w-28 h-28 rounded-full object-cover border-4 border-indigo-500">
        @else
            <div class="w-28 h-28 rounded-full bg-indigo-600 text-white flex items-center justify-center text-3xl font-bold">
                {{ strtoupper(substr(auth()->user()->name,0,1)) }}
            </div>
        @endif

        <!-- INFO -->
        <div>
            <h2 class="text-2xl font-bold text-gray-800">
                {{ auth()->user()->name }}
            </h2>

            <p class="text-gray-500">{{ auth()->user()->university }}</p>

            <div class="mt-2 text-sm text-gray-600">
                📞 {{ auth()->user()->phone }}
            </div>

            <div class="mt-3">
                <a href="{{ route('student.profile') }}"
                   class="bg-indigo-600 text-white px-4 py-1 rounded-lg text-sm hover:bg-indigo-700">
                    Edit Profile
                </a>
            </div>
        </div>

    </div>

    <!-- 📄 BIO -->
    <div class="bg-white p-6 rounded-2xl shadow">
        <h3 class="font-semibold mb-2 text-gray-700">About Me</h3>
        <p class="text-gray-600 text-sm">
            {{ auth()->user()->bio ?? 'No bio added yet.' }}
        </p>
    </div>

    <!-- 🧠 SKILLS -->
    <div class="bg-white p-6 rounded-2xl shadow">
        <h3 class="font-semibold mb-3 text-gray-700">Skills</h3>

        <div class="flex flex-wrap gap-2">
            @foreach(explode(',', auth()->user()->skills ?? '') as $skill)
                <span class="bg-indigo-100 text-indigo-700 px-3 py-1 rounded-full text-sm">
                    {{ trim($skill) }}
                </span>
            @endforeach
        </div>
    </div>

    <!-- 💼 EXPERIENCE -->
    <div class="bg-white p-6 rounded-2xl shadow">
        <h3 class="font-semibold mb-2 text-gray-700">Experience</h3>
        <p class="text-gray-600 text-sm">
            {{ auth()->user()->experience ?? 'No experience added.' }}
        </p>
    </div>

    <!-- 🏆 ACHIEVEMENTS -->
    <div class="bg-white p-6 rounded-2xl shadow">
        <h3 class="font-semibold mb-2 text-gray-700">Achievements & Certificates</h3>

        <!-- TEXT -->
        <p class="text-gray-600 text-sm mb-3">
            {{ auth()->user()->achievements ?? 'No achievements added.' }}
        </p>

        <!-- FILE PREVIEW -->
        @if(auth()->user()->certificate)

            @php
                $file = auth()->user()->certificate;
                $ext = pathinfo($file, PATHINFO_EXTENSION);
            @endphp

            <!-- 🖼 IMAGE -->
            @if(in_array(strtolower($ext), ['jpg','jpeg','png','webp']))
                <img src="{{ asset('storage/' . $file) }}"
                    class="w-40 rounded-lg shadow border">

            <!-- 📄 PDF -->
            @elseif($ext === 'pdf')
                <a href="{{ asset('storage/' . $file) }}" target="_blank"
                class="text-indigo-600 underline text-sm">
                    📄 View Certificate (PDF)
                </a>

            @endif

        @else
            <p class="text-gray-400 text-sm">No certificate uploaded.</p>
        @endif

    </div>

    <!-- 📄 CV -->
    <div class="bg-white p-6 rounded-2xl shadow">
        <h3 class="font-semibold mb-2 text-gray-700">CV</h3>

        @if(auth()->user()->cv)
            <a href="{{ asset('storage/' . auth()->user()->cv) }}" target="_blank"
               class="text-indigo-600 underline text-sm">
                📄 View CV
            </a>
        @else
            <p class="text-gray-500 text-sm">No CV uploaded.</p>
        @endif
    </div>

</div>

</body>
</html>