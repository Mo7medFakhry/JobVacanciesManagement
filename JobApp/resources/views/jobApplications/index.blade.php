<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('My Applications') }}
        </h2>
    </x-slot>

    <!-- Validation Success -->
    @if (session('success'))
    <div class="bg-green-100 border border-green-400 text-green-800 px-4 py-3 rounded relative mb-4" role="alert">
        <strong class="font-bold">Success!</strong>
        <span class="block sm:inline">{{ session('success') }}</span>
    </div>
    @endif

    <div class="py-12">
        <div class="bg-black shadow-lg rounded-lg p-6 max-w-7xl  mx-auto space-y-4">
            @forelse ($jobApplications as $jobApplication)
            <div class="bg-gray-800 p-4 rounded-lg">
                <!--job Item  -->
                <div>
                    <a href="{{ route('jobVacancies.show', $jobApplication->jobVacancy->id) }}"
                        class="text-lg font-semibold text-blue-400 hover:underline">{{ $jobApplication->jobVacancy->title }}</a>
                    <p class="text-sm text-white">{{ $jobApplication->jobVacancy->company->name }} </p>
                    <p class="text-sm text-white">Location: {{ $jobApplication->jobVacancy->location }}</p>
                </div>
                <div class="flex items-center justify-between">
                    <p class="text-sm text-white mt-1">Applied on: {{ $jobApplication->created_at->format('M d, Y') }}</p>
                    <p class="bg-blue-500 text-white px-3 py-1 rounded-md"> {{ $jobApplication->jobVacancy->type }}</p>
                </div>


                <div class="flex items-center gap-2">
                    <span>Applied With: {{ $jobApplication->resume->filename }} </span>
                    <a href="{{ Storage::disk('public')->url($jobApplication->resume->path) }}" target="_blank"
                        class="bg-blue-500 text-white px-3 py-1 rounded-md">View Resume</a>
                </div>

                <div class="flex flex-start flex-col gap-2 mt-4">
                    <div class="flex items-center gap-2">
                        @php
                        $status = $jobApplication->status;
                        $statusClass = match($status) {
                        'pending' => 'bg-yellow-500',
                        'accepted' => 'bg-green-500',
                        'rejected' => 'bg-red-500',
                        };
                        @endphp
                        <p class="text-sm {{ $statusClass }} w-fit rounded-md p-2">Status: {{ $jobApplication->status }}
                        </p>
                        <p class="text-sm bg-indigo-600 text-white p-2 rounded-md w-fit">
                            Score: {{ $jobApplication->aiGeneratedScore }}
                        </p>
                    </div>
                    <h4 class="text-md font-bold">FeedbackAi:</h4>
                    <p class="text-sm text-white"> {{ $jobApplication->aiGeneratedFeedback }}</p>
                </div>
            </div>
            @empty
            <p class="text-white">No job applications found.</p>
            @endforelse
        </div>
        <div class="mt-6">
            {{ $jobApplications->links() }}
        </div>
    </div>
</x-app-layout>
