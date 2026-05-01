@extends('layouts.app')

@section('content')

<div class="max-w-6xl mx-auto">

    <h2 class="text-2xl font-bold mb-6">
        📥 All Applications
    </h2>

    @foreach($applications as $app)

    <div class="bg-white p-5 mb-4 rounded shadow">

        <h3 class="font-bold">
            {{ $app->user->name }}
        </h3>

        <p class="text-sm text-gray-500">
            {{ $app->job->title }} • {{ $app->job->company }}
        </p>

        <a href="{{ asset('storage/'.$app->cv) }}"
           target="_blank"
           class="text-indigo-600 text-sm underline">
            View CV
        </a>

    </div>

    @endforeach

</div>

@endsection