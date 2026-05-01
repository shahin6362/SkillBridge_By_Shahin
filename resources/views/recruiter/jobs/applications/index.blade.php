@extends('layouts.app')

@section('content')

<div class="max-w-6xl mx-auto">

    <!-- HEADER -->
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold">
            📥 All Applications
        </h2>

        <a href="{{ route('recruiter.dashboard') }}"
           class="bg-gray-200 px-4 py-2 rounded-lg text-sm hover:bg-gray-300">
            ← Back
        </a>
    </div>

    @forelse($applications as $app)

    <div class="bg-white p-5 mb-4 rounded-xl shadow hover:shadow-md transition">

        <div class="flex justify-between items-center">

            <!-- USER -->
            <div class="flex items-center gap-3">

                <img src="{{ $app->user->profile_photo 
                    ? asset('storage/'.$app->user->profile_photo) 
                    : 'https://ui-avatars.com/api/?name='.$app->user->name }}"
                     class="w-10 h-10 rounded-full">

                <div>
                    <h3 class="font-semibold">
                        {{ $app->user->name }}
                    </h3>

                    <p class="text-sm text-gray-500">
                        {{ $app->user->email }}
                    </p>
                </div>
            </div>

            <!-- STATUS -->
            <span class="text-xs px-3 py-1 rounded-full
                @if($app->status == 'accepted') bg-green-100 text-green-700
                @elseif($app->status == 'rejected') bg-red-100 text-red-700
                @else bg-yellow-100 text-yellow-700
                @endif">

                {{ ucfirst($app->status ?? 'pending') }}
            </span>

        </div>

        <!-- JOB INFO -->
        <div class="mt-3 text-sm text-gray-600">
            💼 {{ $app->job->title }} — {{ $app->job->company }}
        </div>

        <!-- CV -->
        <div class="mt-3 flex gap-3">

            <a href="{{ asset('storage/'.$app->cv) }}"
               target="_blank"
               class="bg-indigo-600 text-white px-3 py-1 rounded text-sm">
                View CV
            </a>

            <a href="{{ asset('storage/'.$app->cv) }}"
               download
               class="bg-gray-200 px-3 py-1 rounded text-sm">
                Download
            </a>

        </div>

    </div>

    @empty
        <div class="bg-white p-6 rounded shadow text-center text-gray-500">
            🚫 No applications found
        </div>
    @endforelse

</div>

@endsection