@extends('layouts.app')

@section('content')

<div class="max-w-6xl mx-auto">

    <!-- 🔝 HEADER -->
    <div class="flex justify-between items-center mb-6">

        <div>
            <h2 class="text-2xl font-bold">
                📊 Applicants for: {{ $job->title }}
            </h2>
            <p class="text-sm text-gray-500">
                Manage and review candidates efficiently
            </p>
        </div>

        <a href="{{ route('recruiter.jobs.index') }}"
           class="bg-gray-200 px-4 py-2 rounded-lg text-sm hover:bg-gray-300">
            ← Back
        </a>
    </div>


    @forelse($applications as $app)

    <div class="bg-white p-6 mb-5 rounded-2xl shadow hover:shadow-lg transition">

        <!-- 👤 PROFILE -->
        <div class="flex justify-between items-center">

            <div class="flex items-center gap-4">

                <!-- IMAGE -->
                <img src="{{ $app->user->profile_photo 
                    ? asset('storage/'.$app->user->profile_photo) 
                    : 'https://ui-avatars.com/api/?name='.$app->user->name }}"
                     class="w-12 h-12 rounded-full object-cover border">

                <div>
                    <!-- CLICKABLE NAME -->
                    <button onclick="openProfileModal({{ $app->id }})"
                        class="text-lg font-semibold text-indigo-600 hover:underline">
                        {{ $app->user->name }}
                    </button>

                    <p class="text-sm text-gray-500">
                        {{ $app->user->email }}
                    </p>

                    @if($app->user->phone)
                        <p class="text-xs text-gray-400">
                            📞 {{ $app->user->phone }}
                        </p>
                    @endif
                </div>

            </div>

            <!-- STATUS -->
            <span class="px-3 py-1 text-xs rounded-full font-semibold
                @if($app->status === 'accepted') bg-green-100 text-green-700
                @elseif($app->status === 'rejected') bg-red-100 text-red-700
                @else bg-yellow-100 text-yellow-700
                @endif">
                {{ ucfirst($app->status ?? 'pending') }}
            </span>

        </div>

        <!-- MESSAGE -->
        @if($app->message)
            <div class="mt-4 text-sm text-gray-700 bg-gray-50 p-3 rounded">
                <strong>Message:</strong> {{ $app->message }}
            </div>
        @endif

        <!-- CV -->
        <div class="mt-4 flex gap-3">
            <a href="{{ asset('storage/'.$app->cv) }}"
               target="_blank"
               class="bg-indigo-600 text-white px-4 py-2 rounded text-sm hover:bg-indigo-700">
                📄 View CV
            </a>

            <a href="{{ asset('storage/'.$app->cv) }}"
               download
               class="bg-gray-200 px-4 py-2 rounded text-sm hover:bg-gray-300">
                ⬇ Download
            </a>
        </div>

        <!-- ACTION -->
        <div class="mt-4 flex gap-3">

            <form method="POST"
                  action="{{ route('applications.updateStatus', $app->id) }}">
                @csrf
                @method('PATCH')
                <input type="hidden" name="status" value="accepted">

                <button class="bg-green-500 text-white px-4 py-1 rounded text-sm hover:bg-green-600">
                    Accept
                </button>
            </form>

            <form method="POST"
                  action="{{ route('applications.updateStatus', $app->id) }}">
                @csrf
                @method('PATCH')
                <input type="hidden" name="status" value="rejected">

                <button class="bg-red-500 text-white px-4 py-1 rounded text-sm hover:bg-red-600">
                    Reject
                </button>
            </form>

        </div>

    </div>

    @empty
        <div class="bg-white p-6 rounded-xl shadow text-center text-gray-500">
            🚫 No applicants yet
        </div>
    @endforelse

</div>


<!-- 🔥 PROFILE MODAL -->
<div id="profileModal"
     class="fixed inset-0 bg-black bg-opacity-40 hidden items-center justify-center z-50">

    <div class="bg-white p-6 rounded-2xl w-full max-w-lg relative shadow-xl">

        <button onclick="closeModal()"
                class="absolute top-3 right-4 text-gray-500 text-xl hover:text-red-500">
            ✖
        </button>

        <div id="modalContent"></div>

    </div>
</div>


<script>
function openProfileModal(appId) {

    let apps = @json($applications);
    let selected = apps.find(a => a.id === appId);
    let user = selected.user;

    document.getElementById('modalContent').innerHTML = `
        <div class="text-center">

            <img src="${user.profile_photo 
                ? '/storage/' + user.profile_photo 
                : 'https://ui-avatars.com/api/?name=' + user.name}"
                 class="w-24 h-24 rounded-full mx-auto mb-4 object-cover border">

            <h2 class="text-xl font-bold">${user.name}</h2>
            <p class="text-sm text-gray-500">${user.email}</p>

            ${user.phone ? `<p class="text-sm mt-1">📞 ${user.phone}</p>` : ''}

        </div>

        <div class="mt-6 space-y-4 text-sm text-gray-700">

            ${user.education ? `
            <div>
                <h4 class="font-semibold">🎓 Education</h4>
                <p>${user.education}</p>
            </div>` : ''}

            ${user.experience ? `
            <div>
                <h4 class="font-semibold">💼 Experience</h4>
                <p>${user.experience}</p>
            </div>` : ''}

            ${user.skills ? `
            <div>
                <h4 class="font-semibold">🛠 Skills</h4>
                <div class="flex flex-wrap gap-2 mt-2">
                    ${user.skills.split(',').map(skill => 
                        `<span class="bg-indigo-100 text-indigo-700 px-3 py-1 rounded-full text-xs">${skill.trim()}</span>`
                    ).join('')}
                </div>
            </div>` : ''}

            ${selected.message ? `
            <div>
                <h4 class="font-semibold">✉ Message</h4>
                <p class="bg-gray-100 p-2 rounded">${selected.message}</p>
            </div>` : ''}

        </div>
    `;

    document.getElementById('profileModal').classList.remove('hidden');
    document.getElementById('profileModal').classList.add('flex');
}

function closeModal() {
    document.getElementById('profileModal').classList.add('hidden');
}
</script>

@endsection