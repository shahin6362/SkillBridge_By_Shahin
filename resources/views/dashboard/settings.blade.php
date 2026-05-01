<!DOCTYPE html>
<html>
<head>
    @vite(['resources/css/app.css'])
</head>

<body class="bg-gray-100">

<div class="max-w-4xl mx-auto mt-10 space-y-6">

    <!-- 🔙 BACK -->
    <a href="{{ route('student.dashboard') }}"
       class="text-indigo-600 font-semibold hover:underline">
        ← Back to Dashboard
    </a>

    <h2 class="text-2xl font-bold">⚙ Account Settings</h2>

    <!-- SUCCESS -->
    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded">
            {{ session('success') }}
        </div>
    @endif

    <!-- ================= PROFILE ================= -->
    <div class="bg-white p-6 rounded-2xl shadow">
        <h3 class="font-semibold mb-4">👤 Profile Info</h3>

        <form method="POST" action="{{ route('settings.profile') }}" class="space-y-3">
            @csrf

            <input name="name" value="{{ auth()->user()->name }}"
                class="w-full p-3 border rounded-lg" placeholder="Name">

            <input name="email" value="{{ auth()->user()->email }}"
                class="w-full p-3 border rounded-lg" placeholder="Email">

            <button class="bg-indigo-600 text-white px-4 py-2 rounded-lg">
                Save Changes
            </button>
        </form>
    </div>

    <!-- ================= PASSWORD ================= -->
    <div class="bg-white p-6 rounded-2xl shadow">
        <h3 class="font-semibold mb-4">🔐 Change Password</h3>

        <form method="POST" action="{{ route('settings.password') }}" class="space-y-3">
            @csrf

            <input type="password" name="current_password"
                class="w-full p-3 border rounded-lg"
                placeholder="Current Password">

            <input type="password" name="password"
                class="w-full p-3 border rounded-lg"
                placeholder="New Password">

            <input type="password" name="password_confirmation"
                class="w-full p-3 border rounded-lg"
                placeholder="Confirm Password">

            <button class="bg-indigo-600 text-white px-4 py-2 rounded-lg">
                Update Password
            </button>
        </form>
    </div>

    <!-- ================= DANGER ZONE ================= -->
    <div class="bg-white p-6 rounded-2xl shadow border border-red-200">
        <h3 class="font-semibold text-red-600 mb-4">⚠ Danger Zone</h3>

        <form method="POST" action="{{ route('settings.delete') }}">
            @csrf
            @method('DELETE')

            <button onclick="return confirm('Are you sure? This cannot be undone!')"
                class="bg-red-600 text-white px-4 py-2 rounded-lg">
                Delete Account
            </button>
        </form>
    </div>

</div>

</body>
</html>