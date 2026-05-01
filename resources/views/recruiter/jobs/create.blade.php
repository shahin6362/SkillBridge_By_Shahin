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

<body class="bg-gray-100 flex flex-col items-center py-10">

<div class="w-full max-w-4xl bg-white p-8 rounded-2xl shadow-xl animate-up">

    <!-- HEADER -->
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">💼 Post a Job</h2>
        <p class="text-sm text-gray-500">Fill in the details to attract top candidates</p>
    </div>

    <!-- ERROR -->
    @if($errors->any())
        <div class="bg-red-100 text-red-700 p-3 mb-4 rounded">
            {{ implode(', ', $errors->all()) }}
        </div>
    @endif

    <form method="POST" action="{{ route('recruiter.jobs.store') }}" enctype="multipart/form-data" class="grid grid-cols-2 gap-5">
        @csrf

        <!-- TITLE -->
        <div class="col-span-2">
            <label class="text-sm font-semibold text-gray-600">Job Title</label>
            <input name="title"
                class="w-full mt-1 p-3 border rounded-lg focus:ring-2 focus:ring-indigo-500 focus:outline-none"
                placeholder="e.g. Software Engineer">
        </div>

        <!-- COMPANY -->
        <div>
            <label class="text-sm font-semibold text-gray-600">Company</label>
            <input name="company"
                class="w-full mt-1 p-3 border rounded-lg focus:ring-2 focus:ring-indigo-500"
                placeholder="Company Name">
        </div>

        <!-- LOCATION -->
        <div>
            <label class="text-sm font-semibold text-gray-600">Location</label>
            <input name="location"
                class="w-full mt-1 p-3 border rounded-lg focus:ring-2 focus:ring-indigo-500"
                placeholder="Dhaka, Bangladesh">
        </div>

        <!-- LOCATION URL -->
        <div class="col-span-2">
            <label class="text-sm font-semibold text-gray-600">Location Map URL</label>
            <input name="location_url"
                class="w-full mt-1 p-3 border rounded-lg focus:ring-2 focus:ring-indigo-500"
                placeholder="Google Maps link">
        </div>

        <!-- SALARY -->
        <div>
            <label class="text-sm font-semibold text-gray-600">Salary Range</label>
            <input name="salary_range"
                class="w-full mt-1 p-3 border rounded-lg focus:ring-2 focus:ring-indigo-500"
                placeholder="e.g. 50k - 80k">
        </div>

        <!-- JOB TYPE -->
        <div>
            <label class="text-sm font-semibold text-gray-600">Job Type</label>
            <select name="job_type"
                class="w-full mt-1 p-3 border rounded-lg focus:ring-2 focus:ring-indigo-500">
                <option value="full-time">Full Time</option>
                <option value="part-time">Part Time</option>
                <option value="remote">Remote</option>
                <option value="internship">Internship</option>
            </select>
        </div>

        <!-- DEADLINE -->
        <div>
            <label class="text-sm font-semibold text-gray-600">Application Deadline</label>
            <input type="date" name="deadline"
                class="w-full mt-1 p-3 border rounded-lg focus:ring-2 focus:ring-indigo-500">
        </div>

        <!-- IMAGE -->
        <div class="col-span-2">
            <label class="text-sm font-semibold text-gray-600">Job Banner (Optional)</label>
            <input type="file" name="image"
                class="w-full mt-1 p-3 border rounded-lg">
        </div>

        <!-- DESCRIPTION -->
        <div class="col-span-2">
            <label class="text-sm font-semibold text-gray-600">Job Description</label>
            <textarea name="description" rows="5"
                class="w-full mt-1 p-3 border rounded-lg focus:ring-2 focus:ring-indigo-500"
                placeholder="Describe responsibilities, tasks, etc."></textarea>
        </div>

        <!-- REQUIREMENTS -->
        <div class="col-span-2">
            <label class="text-sm font-semibold text-gray-600">Requirements</label>
            <textarea name="requirements" rows="4"
                class="w-full mt-1 p-3 border rounded-lg focus:ring-2 focus:ring-indigo-500"
                placeholder="Skills, experience, qualifications..."></textarea>
        </div>

        <!-- BUTTON -->
        <button
            class="col-span-2 bg-indigo-600 text-white py-3 rounded-xl font-semibold hover:bg-indigo-700 transition transform hover:scale-[1.02] shadow">
            🚀 Publish Job
        </button>

    </form>

</div>

<!-- 🔙 BACK TO DASHBOARD -->
<div class="mt-6">
    <a href="{{ route('recruiter.dashboard') }}"
       class="flex items-center gap-2 bg-white px-6 py-3 rounded-xl shadow hover:shadow-md text-gray-700 font-semibold transition">
        ⬅ Back to Dashboard
    </a>
</div>

</body>
</html>