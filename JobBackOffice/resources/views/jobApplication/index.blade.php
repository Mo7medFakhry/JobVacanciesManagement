<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Job Applications') }} {{ request('archived') == 'true' ? 'Archived' : '' }}
        </h2>
    </x-slot>

    <div class="overflow-x-auto p-6">
        <x-toast-notification />
        <!-- Archived Job Applications Button -->
        <div class="flex justify-end items-center space-x-2">
            <div>
                @if (request('archived') == 'true')
                    <!-- Active Job Application Button -->
                    <a href="{{ route('jobApplications.index') }}"
                        class="inline-flex items-center px-4 py-2 bg-black text-white rounded-md hover:bg-black">
                        View Active Applications
                    </a>
                @else
                    <a href="{{ route('jobApplications.index', ['archived' => 'true']) }}"
                        class="inline-flex items-center px-4 py-2 bg-black text-white rounded-md hover:bg-black">
                        View Archived Applications
                    </a>
                @endif
            </div>
        </div>
        <!-- Job Applications Table -->
        <table class="min-w-full divide-y divide-gray-200 rounded-lg shadow mt-4 bg-white">
            <thead>
                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Applicant Name</th>
                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Position</th>
                @if (auth()->user()->role == 'admin')
                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Company</th>
                @endif
                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Status</th>
                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Actions</th>
            </thead>
            <tbody>
                @forelse ($jobApplications as $jobApplication)
                    <tr class="border-b">
                        <td class="px-6 py-4 text-gray-800">
                            @if(request()->input('archived') == true)
                                <span class="px-6 py-4 text-gray-800">{{ $jobApplication->user->name }}</span>
                            @else
                                <a class="text-blue-600 hover:text-blue-900 underline"
                                    href="{{ route('jobApplications.show', $jobApplication->id) }}">{{ $jobApplication->user->name }}</a>
                            @endif
                        </td>

                        <td class="px-6 py-4 text-gray-800">
                            {{ $jobApplication->jobVacancy->title }}
                        </td>

                        @if(auth()->user()->role == 'admin')
                        <td class="px-6 py-4 text-gray-800">
                            {{ $jobApplication->jobVacancy->company->name }}
                        </td>
                        @endif
                        
                        <td class="px-6 py-4
                                    @if ($jobApplication->status == 'accepted')
                                        text-green-500
                                    @elseif ($jobApplication->status == 'rejected')
                                        text-red-500
                                    @elseif ($jobApplication->status == 'pending')
                                        text-yellow-500
                                    @endif text-gray-800">
                            {{ ucfirst($jobApplication->status) }}
                        </td>

                        <!-- Action Buttons -->
                        <td>
                            <div class="flex space-x-1">
                                @if (request('archived') == 'true')
                                    <!-- Restore Button -->
                                    <form action="{{ route('jobApplications.restore', $jobApplication->id) }}" method="POST"
                                        class="inline-block"
                                        onsubmit="return confirm('Are you sure you want to restore this application?');">
                                        @csrf
                                        <button type="submit" class="text-green-600 hover:text-green-900 ml-4">
                                            ♻️ Restore
                                        </button>
                                    </form>
                                @else
                                    <!-- View Button -->

                                    <!-- Edit Button -->
                                    <a href="{{ route('jobApplications.edit', $jobApplication->id) }}"
                                        class="text-blue-600 hover:text-blue-900 ">
                                        🖊️ Edit
                                    </a>

                                    <!-- Delete Button -->
                                    <form action="{{ route('jobApplications.destroy', $jobApplication->id) }}" method="POST"
                                        class="inline-block"
                                        onsubmit="return confirm('Are you sure you want to archive this application?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900 ml-4">
                                            🗃️ Archive
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="2" class="px-6 py-4 text-center text-gray-500">
                            No Job Applications found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">
        {{ $jobApplications->links() }}
    </div>
</x-app-layout>
