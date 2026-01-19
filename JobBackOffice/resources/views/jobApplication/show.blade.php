<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $application->user->name }}'s Application for {{ $application->jobVacancy->title }}
        </h2>
    </x-slot>

    <div class="overflow-x-auto p-6">
        <x-toast-notification />

        <!-- Back button -->
        <div class="mb-4">
            <a href="{{ route('jobApplications.index') }}"
                class="inline-flex items-center px-4 py-2 bg-gray-800 text-white rounded-md hover:bg-gray-700">
                ←Back
            </a>
        </div>
        <!-- Applicant details -->
        <div class="w-full mx-auto p-6 bg-white border border-gray-200 rounded-lg shadow-md">
            <div>
                <h3 class="text-lg font-bold">Application Information</h3>
                <p><strong>Applicant:</strong> {{ $application->user->name }}</p>
                <p><strong>Position:</strong> {{ $application->jobVacancy->title }}</p>
                <p><strong>Company:</strong> {{ $application->jobVacancy->company->name }}</p>
                <p><strong>Status:</strong> <span
                        class=" @if ($application->status == 'accepted') text-green-500 @elseif ($application->status == 'rejected') text-red-500  @elseif ($application->status == 'pending') text-yellow-500 @endif text-gray-800">{{ ucfirst($application->status) }}</span>
                </p>
                <p><strong>Resume:</strong> <a class="text-blue-500 hover:text-blue-700 underline"
                        href="{{ $application->resume->fileUri }}" target="_blank">
                        {{ $application->resume->fileUri }}</a>
                </p>
            </div>

            <!-- Edit and Archive Buttons -->
            <div class="flex justify-end items-center space-x-2 mt-4">
                <a href="{{ route('jobApplications.edit', [$application->id, 'redirectToList' => 'false']) }}"
                    class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                    Edit
                </a>
                <form action="{{ route('jobApplications.destroy', parameters: $application->id) }}" method="POST"
                    class="inline-block"
                    onsubmit="return confirm('Are you sure you want to archive this application?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="inline-flex items-center px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700">
                        Archive
                    </button>
                </form>
            </div>

            <!-- Tabs Navigations -->
            <div class="mb-6">
                <ul class="flex space-x-4">
                    <li>
                        <a href="{{ route('jobApplications.show', ['jobApplication' => $application->id, 'tab' => 'resume']) }}"
                            class="px-4 py-2 text-gray-800 font-semibold" {{ request('tab') == 'resume' || request('tab') == '' ? 'border-b-2 border-blue-500' : '' }}>Resume</a>
                    </li>

                    <li>
                        <a href="{{ route('jobApplications.show', ['jobApplication' => $application->id, 'tab' => 'aiFeedback']) }}"
                            class="px-4 py-2 text-gray-800 font-semibold" {{ request('tab') == 'aiFeedback' ? 'border-b-2 border-blue-500' : '' }}>AI Feedback</a>
                    </li>
                </ul>
            </div>

            <!-- Tab Content -->
            <div>
                <!-- Resume Tab -->
                <div id="resume" class="{{ request('tab') == 'resume' || request('tab') == '' ? 'block' : 'hidden'  }}">
                    <table class="min-w-full bg-gray-200 rounded-lg shadow">
                        <thead>
                            <tr>
                                <th class="px-4 py-2 text-left bg-gray-300 rounded-tl-lg">Summary</th>
                                <th class="px-4 py-2 text-left bg-gray-300">Skills</th>
                                <th class="px-4 py-2 text-left bg-gray-300">Experience</th>
                                <th class="px-4 py-2 text-left bg-gray-300 rounded-tr-lg">Education</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr>
                                <td class="px-4 py-2">{{ $application->resume->summary }}</td>
                                <td class="px-4 py-2">{{ $application->resume->skills }}</td>
                                <td class="px-4 py-2">{{ $application->resume->experience }}</td>
                                <td class="px-4 py-2">{{ $application->resume->education }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- AI Feedback Tab -->
                <div id="aiFeedback" class="{{ request('tab') == 'aiFeedback' ? 'block' : 'hidden' }}">
                    <table class="min-w-full bg-gray-200 rounded-lg shadow">
                        <thead>
                            <tr>
                                <th class="px-4 py-2 text-left bg-gray-300 rounded-tl-lg">AI Score</th>
                                <th class="px-4 py-2 text-left bg-gray-300">Feedback</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr>
                                <td class="px-4 py-2">{{$application->aiGeneratedScore }}</td>
                                <td class="px-4 py-2">{{$application->aiGeneratedFeedback }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
