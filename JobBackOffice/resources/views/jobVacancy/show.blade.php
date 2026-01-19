<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $vacancy->title }}
        </h2>
    </x-slot>

    <div class="overflow-x-auto p-6">
        <x-toast-notification />

        <!-- Back button -->
        <div class="mb-4">
            <a href="{{ route('jobVacancies.index') }}"
                class="inline-flex items-center px-4 py-2 bg-gray-800 text-white rounded-md hover:bg-gray-700">
                ←Back
            </a>
        </div>
        <!-- job vacancy details -->
        <div class="w-full mx-auto p-6 bg-white border border-gray-200 rounded-lg shadow-md">
            <div>
                <h3 class="text-lg font-bold">Job Vacancy Information</h3>
                <p><strong>Company:</strong> {{ $vacancy->company->name }}</p>
                <p><strong>Location:</strong> {{ $vacancy->location }}</p>
                <p><strong>Type:</strong> {{ $vacancy->type }}</p>
                <p><strong>Salary:</strong> {{ $vacancy->salary }}</p>
                <p><strong>Description:</strong> {{ $vacancy->description }}</p>

            </div>

            <!-- Edit and Archive Buttons -->
            <div class="flex justify-end items-center space-x-2 mt-4">
                <a href="{{ route('jobVacancies.edit', [$vacancy->id, 'redirectToList' => 'false']) }}"
                    class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                    Edit
                </a>
                <form action="{{ route('jobVacancies.destroy', $vacancy->id) }}" method="POST" class="inline-block"
                    onsubmit="return confirm('Are you sure you want to archive this ?');">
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
                        <a href="{{ route('jobVacancies.show', ['jobVacancy' => $vacancy->id, 'tab' => 'applications']) }}"
                            class="px-4 py-2 text-gray-800 font-semibold" {{ request('tab') == 'applications' || request('tab') == '' ? 'border-b-2 border-blue-500' : '' }}>Applications</a>
                    </li>
                </ul>
            </div>

            <!-- Tab Content -->
            <div>
                <!-- Applications Content -->
                <div id="applications"
                    class="{{ request('tab') == 'applications' || request('tab') == '' ? 'block' : 'hidden' }}">
                    <table class="min-w-full bg-gray-200 rounded-lg shadow">
                        <thead>
                            <tr>
                                <th class="px-4 py-2 text-left bg-gray-300 rounded-tl-lg">Job Title</th>
                                <th class="px-4 py-2 text-left bg-gray-300">ApplicantName</th>
                                <th class="px-4 py-2 text-left bg-gray-300">Status</th>
                                <th class="px-4 py-2 text-left bg-gray-300 rounded-tr-lg">Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($vacancy->jobApplications as $application)
                                <tr>
                                    <td class="px-4 py-2">{{$application->title}}</td>
                                    <td class="px-4 py-2">{{$application->user->name }}</td>
                                    <td class="px-4 py-2">{{ $application->status }}</td>
                                    <td class="px-4 py-2">
                                        <a href="{{ route('jobApplications.show', $application->id) }}"
                                            class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">View</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-2 text-center">No applications found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
