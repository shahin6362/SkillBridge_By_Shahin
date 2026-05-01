<!DOCTYPE html>
<html>
<head>
    @vite(['resources/css/app.css'])

    <style>
        @keyframes fadeIn {
            from {opacity: 0; transform: translateY(30px);}
            to {opacity: 1; transform: translateY(0);}
        }

        @keyframes slideLeft {
            from {opacity: 0; transform: translateX(-80px);}
            to {opacity: 1; transform: translateX(0);}
        }

        .animate-fade {
            animation: fadeIn 0.8s ease forwards;
        }

        .animate-left {
            animation: slideLeft 1s ease forwards;
        }
    </style>
</head>

<body class="fixed inset-0 grid grid-cols-1 md:grid-cols-2">

<!-- 🔵 LEFT -->
<div class="hidden md:flex bg-gradient-to-br from-blue-600 to-indigo-800 
            text-white flex-col justify-center items-center px-10 animate-left">

    <h1 class="text-5xl font-bold mb-6">SkillBridge 🚀</h1>

    <p class="text-lg text-center max-w-md opacity-90">
        Connect students with recruiters and unlock endless opportunities.
    </p>

</div>

<!-- ⚪ RIGHT -->
<div class="bg-white flex items-center justify-center animate-fade">

    <div class="w-full max-w-md p-8">

        <h2 class="text-3xl font-bold mb-2">Welcome Back</h2>
        <p class="text-gray-500 mb-6">Login to your account</p>

        <!-- SUCCESS -->
        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-2 mb-4 rounded">
                {{ session('success') }}
            </div>
        @endif

        <!-- ERROR -->
        @if($errors->any())
            <div class="bg-red-100 text-red-700 p-2 mb-4 rounded">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="/login" class="space-y-4">
            @csrf

            <!-- Email -->
            <input name="email" type="email"
                class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-blue-500"
                placeholder="Email address">

            <!-- Password -->
            <input name="password" type="password"
                class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-blue-500"
                placeholder="Password">

            <!-- Role -->
            <select name="role"
                class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-blue-500">
                <option value="student">🎓 Student</option>
                <option value="recruiter">💼 Recruiter</option>
                <option value="admin">🔥 Admin</option>
            </select>

            <!-- Remember -->
            <div class="flex justify-between text-sm">
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="remember">
                    Remember
                </label>

                <a href="/forgot-password" class="text-blue-600 hover:underline">
                    Forgot?
                </a>
            </div>

            <!-- Button -->
            <button type="submit"
                class="w-full bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700 transition font-semibold">
                Login
            </button>

        </form>

        <p class="text-sm text-gray-500 mt-6 text-center">
            Don’t have an account?
            <a href="/register" class="text-blue-600 font-semibold hover:underline">
                Register
            </a>
        </p>

    </div>

</div>

</body>
</html>