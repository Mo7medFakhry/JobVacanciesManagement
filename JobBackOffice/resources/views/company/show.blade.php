<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $company->name }}
        </h2>
    </x-slot>

    <div class="overflow-x-auto p-6">
        <x-toast-notification />

        <!-- Back button -->
        @if(auth()->user()->role == 'admin')
            <div class="mb-4">
                <a href="{{ route('companies.index') }}"
                    class="inline-flex items-center px-4 py-2 bg-gray-800 text-white rounded-md hover:bg-gray-700">
                    ←Back
                </a>
            </div>
        @endif

        <!-- company details -->
        <div class="w-full mx-auto p-6 bg-white border border-gray-200 rounded-lg shadow-md">
            <div>
                <h3 class="text-lg font-bold">Company Information</h3>
                <p><strong>Name:</strong> {{ $company->name }}</p>
                <p><strong>Address:</strong> {{ $company->address }}</p>
                <p><strong>Industry:</strong> {{ $company->industry }}</p>
                <p><strong>Website:</strong><a class="text-blue-600 hover:text-blue-900 underline"
                        href="{{ $company->website }}" target="_blank"> {{ $company->website }} </p>
            </div>

            <!-- Edit and Archive Buttons -->
            <div class="flex justify-end items-center space-x-2 mt-4">
                @if(auth()->user()->role == 'companyOwner')
                    <a href="{{ route('myCompany.edit') }}"
                        class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                        Edit
                    </a>
                @else
                <a href="{{ route('companies.edit', [$company->id, 'redirectToList' => 'false']) }}"
                    class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                    Edit
                </a>
                @endif

                @if(auth()->user()->role == 'admin')
                    <form action="{{ route('companies.destroy', $company->id) }}" method="POST" class="inline-block"
                        onsubmit="return confirm('Are you sure you want to archive this Company?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="inline-flex items-center px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700">
                            Archive
                        </button>
                    </form>
                @endif
            </div>

            @if(auth()->user()->role == 'admin')
                <!-- Tabs Navigations -->
                <div class="mb-6">
                    <ul class="flex space-x-4">
                        <li>
                            <a href="{{ route('companies.show', ['company' => $company->id, 'tab' => 'jobs']) }}"
                                class="px-4 py-2 text-gray-800 font-semibold" {{ request('tab') == 'jobs' || request('tab') == '' ? 'border-b-2 border-blue-500' : '' }}>Jobs</a>
                        </li>

                        <li>
                            <a href="{{ route('companies.show', ['company' => $company->id, 'tab' => 'applications']) }}"
                                class="px-4 py-2 text-gray-800 font-semibold" {{ request('tab') == 'applications' ? 'border-b-2 border-blue-500' : '' }}>Applications</a>
                        </li>
                    </ul>
                </div>

                <!-- Tab Content -->
                <div>
                    <!-- jobs Content -->
                    <div id="jobs" class="{{ request('tab') == 'jobs' || request('tab') == '' ? 'block' : 'hidden'  }}">
                        <table class="min-w-full bg-gray-200 rounded-lg shadow">
                            <thead>
                                <tr>
                                    <th class="px-4 py-2 text-left bg-gray-300 rounded-tl-lg">Title</th>
                                    <th class="px-4 py-2 text-left bg-gray-300">Type</th>
                                    <th class="px-4 py-2 text-left bg-gray-300">Location</th>
                                    <th class="px-4 py-2 text-left bg-gray-300 rounded-tr-lg">Actions</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($company->jobVacancies as $job)
                                    <tr>
                                        <td class="px-4 py-2">{{ $job->title }}</td>
                                        <td class="px-4 py-2">{{ $job->type }}</td>
                                        <td class="px-4 py-2">{{ $job->location }}</td>
                                        <td class="px-4 py-2">
                                            <a href="{{ route('jobVacancies.show', $job->id) }}"
                                                class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">View</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Applications Content -->
                    <div id="applications" class="{{ request('tab') == 'applications' ? 'block' : 'hidden' }}">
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
                                @foreach ($company->jobApplications as $application)
                                    <tr>
                                        <td class="px-4 py-2">{{$application->jobVacancy->title}}</td>
                                        <td class="px-4 py-2">{{$application->user->name }}</td>
                                        <td class="px-4 py-2">{{ $application->status }}</td>
                                        <td class="px-4 py-2">
                                            <a href="{{ route('jobApplications.show', $application->id) }}"
                                                class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">View</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
