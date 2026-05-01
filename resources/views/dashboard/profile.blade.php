<!DOCTYPE html>
<html>
<head>
    @vite(['resources/css/app.css'])

    <style>
        .upload-box {
            border: 2px dashed #cbd5f5;
            transition: 0.3s;
        }
        .upload-box:hover {
            border-color: #6366f1;
            background: #eef2ff;
        }
    </style>
</head>

<body class="bg-gray-100">

<div class="max-w-5xl mx-auto mt-10 bg-white p-8 rounded-2xl shadow">

    <!-- 🔙 BACK -->
    <a href="{{ route('student.dashboard') }}"
       class="text-indigo-600 font-semibold mb-4 inline-block hover:underline">
        ← Back to Dashboard
    </a>

    <h2 class="text-2xl font-bold mb-6">👤 My Profile</h2>

    <!-- ALERT -->
    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 mb-4 rounded">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-100 text-red-700 p-3 mb-4 rounded">
            {{ implode(', ', $errors->all()) }}
        </div>
    @endif

    <form method="POST" action="/student/profile" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <!-- 🧑 AVATAR -->
        <div class="flex items-center gap-6">

            <!-- IMAGE -->
            @if(auth()->user()->profile_photo)
                <img src="{{ asset('storage/' . auth()->user()->profile_photo) }}"
                     class="w-28 h-28 rounded-full object-cover border-4 border-indigo-500 shadow">
            @else
                <div class="w-28 h-28 rounded-full bg-indigo-600 text-white flex items-center justify-center text-3xl font-bold">
                    {{ strtoupper(substr(auth()->user()->name,0,1)) }}
                </div>
            @endif

            <!-- UPLOAD -->
            <div class="flex-1">
                <label class="font-semibold">Profile Picture</label>

                <div class="upload-box mt-2 p-4 rounded-lg text-center cursor-pointer">
                    <input type="file" name="profile_photo" class="w-full text-sm">
                    <p class="text-xs text-gray-500 mt-1">JPG, PNG (Max 2MB)</p>
                </div>
            </div>

        </div>

        <!-- NAME -->
        <input required name="name" value="{{ auth()->user()->name }}"
            class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-indigo-500"
            placeholder="Full Name">

        <!-- PHONE -->
        <input required name="phone" value="{{ auth()->user()->phone }}"
            class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-indigo-500"
            placeholder="Phone">

        <!-- UNIVERSITY -->
        <input required name="university" value="{{ auth()->user()->university }}"
            class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-indigo-500"
            placeholder="University">

        <!-- SKILLS -->
        <input required name="skills" value="{{ auth()->user()->skills }}"
            class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-indigo-500"
            placeholder="Skills (comma separated)">

        <!-- BIO -->
        <textarea required name="bio"
            class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-indigo-500"
            placeholder="Bio">{{ auth()->user()->bio }}</textarea>

        <!-- EXPERIENCE -->
        <textarea name="experience"
            class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-indigo-500"
            placeholder="Experience (optional)">{{ auth()->user()->experience }}</textarea>

        <!-- 🏆 CERTIFICATE -->
        <div>
            <label class="font-semibold">Upload Certificate / Achievement</label>

            <div class="upload-box mt-2 p-4 rounded-lg text-center cursor-pointer">
                <input type="file" name="certificate" class="w-full text-sm">
                <p class="text-xs text-gray-500 mt-1">Image / PDF</p>
            </div>

            @if(auth()->user()->certificate)
                <a href="{{ asset('storage/' . auth()->user()->certificate) }}"
                target="_blank"
                class="text-indigo-600 underline text-sm mt-2 inline-block">
                    🏆 View Certificate
                </a>
            @endif
        </div>

        <!-- 📄 CV -->
        <div>
            <label class="font-semibold">Upload CV</label>

            <div class="upload-box mt-2 p-4 rounded-lg text-center cursor-pointer">
                <input type="file" name="cv" class="w-full text-sm">
                <p class="text-xs text-gray-500 mt-1">PDF / DOC (Max 5MB)</p>
            </div>

            @if(auth()->user()->cv)
                <a href="{{ asset('storage/' . auth()->user()->cv) }}" target="_blank"
                   class="text-indigo-600 underline text-sm mt-2 inline-block">
                    📄 View Uploaded CV
                </a>
            @endif
        </div>

        <!-- BUTTON -->
        <button class="w-full bg-indigo-600 text-white py-3 rounded-lg hover:bg-indigo-700 transition font-semibold">
            Save Profile
        </button>

    </form>

</div>

</body>
</html>