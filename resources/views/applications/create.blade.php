<!DOCTYPE html>
<html>
<head>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        @keyframes fadeUp {
            from {opacity: 0; transform: translateY(20px);}
            to {opacity: 1; transform: translateY(0);}
        }
        .animate-up {
            animation: fadeUp 0.6s ease forwards;
        }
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

<body class="bg-gray-100 flex items-center justify-center min-h-screen">

<div class="w-full max-w-lg bg-white p-8 rounded-2xl shadow-xl animate-up">

    <!-- 🔙 BACK -->
    <a href="{{ route('jobs.index') }}"
       class="text-indigo-600 text-sm font-semibold hover:underline">
        ← Back to Job
    </a>

    <!-- TITLE -->
    <h2 class="text-2xl font-bold text-gray-800 mt-2 mb-6">
        🚀 Apply for a Job
    </h2>

    <!-- ERROR -->
    @if($errors->any())
        <div class="bg-red-100 text-red-700 p-3 mb-4 rounded">
            {{ implode(', ', $errors->all()) }}
        </div>
    @endif

    <!-- 🔥 FORM START -->
    <form method="POST"
          action="{{ route('applications.store') }}"
          enctype="multipart/form-data"
          class="space-y-5">
        @csrf

        <!-- 🔥 CRITICAL -->
        <input type="hidden" name="job_id" value="{{ $job->id }}">

        <!-- JOB INFO (SAFE DISPLAY) -->
        <div>
            <label class="text-sm text-gray-600 font-medium">Job Title</label>
            <input value="{{ $job->title }}"
                   readonly
                   class="w-full mt-1 px-4 py-3 border rounded-lg bg-gray-100">
        </div>

        <div>
            <label class="text-sm text-gray-600 font-medium">Company</label>
            <input value="{{ $job->company }}"
                   readonly
                   class="w-full mt-1 px-4 py-3 border rounded-lg bg-gray-100">
        </div>

        <!-- MESSAGE -->
        <div>
            <label class="text-sm text-gray-600 font-medium">Message (Optional)</label>
            <textarea name="message" rows="4"
                class="w-full mt-1 px-4 py-3 border rounded-lg focus:ring-2 focus:ring-indigo-500"
                placeholder="Write something about why you're a good fit..."></textarea>
        </div>

        <!-- CV SECTION -->
        <div>
            <label class="text-sm font-medium text-gray-700">Attach CV</label>

            @if(auth()->user()->cv)
                <div class="bg-green-100 text-green-700 p-2 rounded text-sm mt-2">
                    ✅ Using your profile CV
                </div>

                <a href="{{ asset('storage/' . auth()->user()->cv) }}"
                   target="_blank"
                   class="text-indigo-600 text-sm underline mt-1 inline-block">
                    📄 View Current CV
                </a>
            @else
                <div class="bg-yellow-100 text-yellow-700 p-2 rounded text-sm mt-2">
                    ⚠️ No CV found. Please upload one below
                </div>
            @endif

            <div class="upload-box mt-3 p-4 rounded-lg text-center">
                <input type="file" name="cv" class="w-full text-sm">
                <p class="text-xs text-gray-500 mt-1">PDF / DOC (Max 5MB)</p>
            </div>
        </div>

        <!-- APPLY BUTTON -->
        @if(isset($alreadyApplied) && $alreadyApplied)
            <button disabled
                class="w-full bg-gray-400 text-white py-3 rounded-lg font-semibold cursor-not-allowed">
                ✅ Already Applied
            </button>
        @else
            <button
                type="submit"
                class="w-full bg-indigo-600 text-white py-3 rounded-lg hover:bg-indigo-700 transition font-semibold">
                Apply Now 🚀
            </button>
        @endif

    </form>

</div>

</body>
</html>