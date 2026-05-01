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

<body class="bg-gray-100 flex items-center justify-center min-h-screen">

<div class="w-full max-w-3xl bg-white p-8 rounded-2xl shadow-xl animate-up">

    <!-- 🔙 BACK -->
    <a href="{{ route('recruiter.jobs.index') }}"
       class="text-indigo-600 text-sm font-semibold hover:underline">
        ← Back
    </a>

    <!-- TITLE -->
    <h2 class="text-2xl font-bold mt-2 mb-6">
        ✏ Edit Job
    </h2>

    <!-- ERROR -->
    @if($errors->any())
        <div class="bg-red-100 text-red-700 p-3 mb-4 rounded">
            {{ implode(', ', $errors->all()) }}
        </div>
    @endif

    <form method="POST" action="{{ route('recruiter.jobs.update', $job->id) }}" enctype="multipart/form-data" class="space-y-5">
        @csrf
        @method('PUT')

        <!-- TITLE -->
        <input name="title" value="{{ $job->title }}"
            class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-indigo-500"
            placeholder="Job Title">

        <!-- COMPANY -->
        <input name="company" value="{{ $job->company }}"
            class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-indigo-500"
            placeholder="Company">

        <!-- LOCATION -->
        <input name="location" value="{{ $job->location }}"
            class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-indigo-500"
            placeholder="Location">

        <!-- LOCATION URL -->
        <input name="location_url" value="{{ $job->location_url }}"
            class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-indigo-500"
            placeholder="Google Map URL">

        <!-- SALARY -->
        <input name="salary_range" value="{{ $job->salary_range }}"
            class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-indigo-500"
            placeholder="Salary">

        <!-- JOB TYPE -->
        <select name="job_type" class="w-full p-3 border rounded-lg">
            <option value="full-time" {{ $job->job_type == 'full-time' ? 'selected' : '' }}>Full-time</option>
            <option value="part-time" {{ $job->job_type == 'part-time' ? 'selected' : '' }}>Part-time</option>
            <option value="remote" {{ $job->job_type == 'remote' ? 'selected' : '' }}>Remote</option>
            <option value="internship" {{ $job->job_type == 'internship' ? 'selected' : '' }}>Internship</option>
        </select>

        <!-- DEADLINE -->
        <input type="date" name="deadline" value="{{ $job->deadline }}"
            class="w-full p-3 border rounded-lg">

        <!-- DESCRIPTION -->
        <textarea name="description" rows="5"
            class="w-full p-3 border rounded-lg"
            placeholder="Job Description">{{ $job->description }}</textarea>

        <!-- REQUIREMENTS -->
        <textarea name="requirements" rows="4"
            class="w-full p-3 border rounded-lg"
            placeholder="Requirements">{{ $job->requirements }}</textarea>

        <!-- IMAGE -->
        <div>
            <label class="text-sm font-semibold">Update Image</label>
            <input type="file" name="image" class="block mt-2">
        </div>

        @if($job->image)
            <img src="{{ asset('storage/'.$job->image) }}"
                 class="w-32 rounded mt-2">
        @endif

        <!-- BUTTON -->
        <button
            class="w-full bg-indigo-600 text-white py-3 rounded-lg hover:bg-indigo-700 transition font-semibold">
            Update Job 🚀
        </button>

    </form>

</div>

</body>
</html>