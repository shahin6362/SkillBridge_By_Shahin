<!DOCTYPE html>
<html>
<head>
    @vite(['resources/css/app.css'])

    <style>
        @keyframes fadeIn {
            from {opacity: 0; transform: translateY(40px);}
            to {opacity: 1; transform: translateY(0);}
        }

        @keyframes slideLeft {
            from {opacity: 0; transform: translateX(-80px);}
            to {opacity: 1; transform: translateX(0);}
        }

        .animate-fade { animation: fadeIn 0.8s ease forwards; }
        .animate-left { animation: slideLeft 1s ease forwards; }
    </style>
</head>

<body class="min-h-screen grid md:grid-cols-2 bg-gray-100">

<!-- 🔵 LEFT SIDE -->
<div class="hidden md:flex flex-col justify-center items-center 
            bg-gradient-to-br from-indigo-600 via-purple-600 to-blue-700 
            text-white px-10 animate-left">

    <h1 class="text-5xl font-bold mb-6">SkillBridge 🚀</h1>

    <p class="text-lg text-center max-w-md opacity-90">
        Build your career. Connect with recruiters. Grow without limits.
    </p>

</div>

<!-- ⚪ RIGHT SIDE -->
<div class="flex items-center justify-center animate-fade">
        <!-- SUCCESS -->
    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <!-- ERROR -->
    @if($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form method="POST" action="/register" 
          class="bg-white p-8 rounded-2xl shadow-xl w-full max-w-md space-y-4">

        @csrf

        <!-- TITLE -->
        <div class="text-center mb-4">
            <h2 class="text-3xl font-bold text-gray-800">Create Account</h2>
            <p class="text-gray-500 text-sm">Join SkillBridge today</p>
        </div>

        <!-- NAME -->
        <input name="name" type="text" placeholder="Full Name"
            class="w-full px-4 py-3 border rounded-lg text-black 
                   focus:ring-2 focus:ring-indigo-500 focus:outline-none">

        <!-- EMAIL -->
        <input name="email" type="email" placeholder="Email address"
            class="w-full px-4 py-3 border rounded-lg text-black 
                   focus:ring-2 focus:ring-indigo-500 focus:outline-none">

        <!-- PASSWORD -->
        <input name="password" type="password" placeholder="Password"
            class="w-full px-4 py-3 border rounded-lg text-black 
                   focus:ring-2 focus:ring-indigo-500 focus:outline-none">

        <!-- CONFIRM -->
        <input name="password_confirmation" type="password" placeholder="Confirm password"
            class="w-full px-4 py-3 border rounded-lg text-black 
                   focus:ring-2 focus:ring-indigo-500 focus:outline-none">

        <!-- ROLE -->
        <select name="role"
            class="w-full px-4 py-3 border rounded-lg text-black 
                   focus:ring-2 focus:ring-indigo-500 focus:outline-none">
            <option value="student">🎓 Student</option>
            <option value="recruiter">💼 Recruiter</option>
        </select>

        <!-- BUTTON -->
        <button
            class="w-full bg-gradient-to-r from-indigo-600 to-purple-600 
                   text-white py-3 rounded-lg font-semibold 
                   hover:scale-[1.02] hover:shadow-lg 
                   transition-all duration-200">
            Register
        </button>

        <!-- LOGIN LINK -->
        <p class="text-sm text-gray-500 text-center mt-4">
            Already have an account?
            <a href="/login" class="text-indigo-600 font-semibold hover:underline">
                Login
            </a>
        </p>

    </form>

</div>

</body>
</html>