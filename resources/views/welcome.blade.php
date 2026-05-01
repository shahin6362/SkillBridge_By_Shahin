<!DOCTYPE html>
<html>
<head>
    @vite(['resources/css/app.css'])

    <style>
        @keyframes fadeUp {
            from {opacity: 0; transform: translateY(40px);}
            to {opacity: 1; transform: translateY(0);}
        }

        @keyframes float {
            0% {transform: translateY(0px);}
            50% {transform: translateY(-10px);}
            100% {transform: translateY(0px);}
        }

        .animate-up {
            animation: fadeUp 1s ease forwards;
        }

        .animate-float {
            animation: float 4s ease-in-out infinite;
        }
    </style>
</head>

<body class="bg-gray-950 text-white">

<!-- 🔥 NAVBAR -->
<div class="flex justify-between items-center px-10 py-6">

    <h1 class="text-2xl font-bold tracking-wide">🚀 SkillBridge</h1>

    <div class="space-x-6 text-sm">
        <a href="/login" class="hover:text-indigo-400">Login</a>
        <a href="/register" class="bg-indigo-600 px-4 py-2 rounded-lg hover:bg-indigo-700 transition">
            Get Started
        </a>
    </div>

</div>

<!-- 🔥 HERO -->
<div class="text-center mt-20 animate-up">

    <h1 class="text-5xl md:text-6xl font-extrabold leading-tight">
        Bridge Your <span class="text-indigo-500">Career</span><br>
        With Real Opportunities
    </h1>

    <p class="text-gray-400 mt-6 max-w-xl mx-auto">
        SkillBridge connects students with recruiters using smart matching, AI-driven profiles, and real-time hiring insights.
    </p>

    <div class="mt-8 space-x-4">
        <a href="/register"
           class="bg-indigo-600 px-6 py-3 rounded-xl hover:bg-indigo-700 transition font-semibold">
            🚀 Start Now
        </a>

        <a href="/login"
           class="border border-gray-600 px-6 py-3 rounded-xl hover:bg-gray-800 transition">
            Login
        </a>
    </div>

</div>

<!-- 🔥 FLOATING CARD -->
<div class="flex justify-center mt-16 animate-float">

    <div class="bg-white text-black p-6 rounded-2xl shadow-2xl w-80">

        <h3 class="text-gray-500 text-sm">Profile Score</h3>

        <p class="text-4xl font-bold text-indigo-600 mt-2">
            92%
        </p>

        <div class="mt-4 w-full bg-gray-200 rounded-full h-2">
            <div class="bg-indigo-600 h-2 rounded-full w-[92%]"></div>
        </div>

        <p class="text-xs text-gray-500 mt-3">
            Complete your profile to unlock more job opportunities
        </p>

    </div>

</div>

<!-- 🔥 FEATURES -->
<div class="mt-28 px-10 grid md:grid-cols-3 gap-8">

    <div class="bg-gray-900 p-6 rounded-2xl shadow hover:shadow-indigo-500/20 transition">
        <h3 class="text-xl font-semibold mb-2">🎯 Smart Matching</h3>
        <p class="text-gray-400 text-sm">
            AI matches your skills with the best job opportunities instantly.
        </p>
    </div>

    <div class="bg-gray-900 p-6 rounded-2xl shadow hover:shadow-indigo-500/20 transition">
        <h3 class="text-xl font-semibold mb-2">📄 One-Click Apply</h3>
        <p class="text-gray-400 text-sm">
            Apply to jobs using your profile and CV in seconds.
        </p>
    </div>

    <div class="bg-gray-900 p-6 rounded-2xl shadow hover:shadow-indigo-500/20 transition">
        <h3 class="text-xl font-semibold mb-2">📊 Profile Score</h3>
        <p class="text-gray-400 text-sm">
            Improve your chances with a dynamic profile scoring system.
        </p>
    </div>

</div>

<!-- 🔥 CTA -->
<div class="mt-32 text-center">

    <h2 class="text-3xl font-bold">
        Ready to level up your career? 🚀
    </h2>

    <a href="/register"
       class="mt-6 inline-block bg-indigo-600 px-8 py-3 rounded-xl hover:bg-indigo-700 transition">
        Join SkillBridge Now
    </a>

</div>

<!-- 🔥 FOOTER -->
<div class="mt-20 text-center text-gray-500 text-sm pb-6">
    © 2026 SkillBridge. All rights reserved.
</div>

</body>
</html>