<!DOCTYPE html>
<html>
<head>
    @vite(['resources/css/app.css'])
</head>

<body class="bg-gray-100 flex items-center justify-center min-h-screen">

<div class="w-full max-w-lg bg-white p-8 rounded-2xl shadow-xl">

    <!-- 🔙 BACK -->
    <a href="{{ route('applications.index') }}"
       class="text-indigo-600 text-sm font-semibold hover:underline">
        ← Back
    </a>

    <!-- TITLE -->
    <h2 class="text-2xl font-bold text-gray-800 mt-2 mb-6">
        ✏️ Edit Application
    </h2>

    <!-- ERROR -->
    @if($errors->any())
        <div class="bg-red-100 text-red-700 p-3 mb-4 rounded">
            {{ implode(', ', $errors->all()) }}
        </div>
    @endif

    <form method="POST"
          action="{{ route('applications.update', $application->id) }}"
          class="space-y-5">
        @csrf
        @method('PUT')

        <!-- 🔒 JOB TITLE -->
        <div>
            <label class="text-sm text-gray-600">Job Title</label>
            <input value="{{ $application->job_title }}"
                class="w-full mt-1 px-4 py-3 border rounded-lg bg-gray-100 cursor-not-allowed"
                readonly>
        </div>

        <!-- 🔒 COMPANY -->
        <div>
            <label class="text-sm text-gray-600">Company</label>
            <input value="{{ $application->company }}"
                class="w-full mt-1 px-4 py-3 border rounded-lg bg-gray-100 cursor-not-allowed"
                readonly>
        </div>

        <!-- ✏️ MESSAGE -->
        <div>
            <label class="text-sm text-gray-600">Message</label>
            <textarea name="message" rows="4"
                class="w-full mt-1 px-4 py-3 border rounded-lg focus:ring-2 focus:ring-indigo-500">{{ old('message', $application->message) }}</textarea>
        </div>

        <!-- 📄 CV (VIEW ONLY) -->
        @if($application->cv)
            <div>
                <label class="text-sm text-gray-600">Your CV</label>
                <div class="mt-2">
                    <a href="{{ $application->cv_url }}"
                       target="_blank"
                       class="text-indigo-600 underline text-sm">
                        📄 View CV
                    </a>
                </div>
            </div>
        @endif

        <!-- BUTTON -->
        <button
            class="w-full bg-indigo-600 text-white py-3 rounded-lg hover:bg-indigo-700 transition font-semibold">
            Update Application
        </button>

    </form>

</div>

</body>
</html>