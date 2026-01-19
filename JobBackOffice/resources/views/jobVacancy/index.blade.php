<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Job Vacancies') }} {{ request('archived') == 'true' ? 'Archived' : '' }}
        </h2>
    </x-slot>

    <div class="overflow-x-auto p-6">
        <x-toast-notification />
        <!-- Archived Category Button -->
        <div class="flex justify-end items-center space-x-2">
            <div>
                @if (request('archived') == 'true')
                    <!-- Active Job Vacancies Button -->
                    <a href="{{ route('jobVacancies.index') }}"
                        class="inline-flex items-center px-4 py-2 bg-black text-white rounded-md hover:bg-black">
                        View Active Vacancies
                    </a>
                @else
                    <a href="{{ route('jobVacancies.index', ['archived' => 'true']) }}"
                        class="inline-flex items-center px-4 py-2 bg-black text-white rounded-md hover:bg-black">
                        View Archived Vacancies
                    </a>
                @endif

                <!-- Add Job Vacancy Button -->
                <a href="{{ route('jobVacancies.create') }}"
                    class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                    Add Job Vacancy
                </a>
            </div>
        </div>
        <!-- Job Vacancy Table -->
        <table class="min-w-full divide-y divide-gray-200 rounded-lg shadow mt-4 bg-white">
            <thead>
                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Title</th>
                @if(auth()->user()->role == 'admin')
                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Company</th>
                @endif
                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Location</th>
                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Type</th>
                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Salary</th>
                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Actions</th>
            </thead>
            <tbody>
                @forelse ($jobVacancies as $vacancy)
                    <tr class="border-b">
                        <td class="px-6 py-4 text-gray-800">
                            @if(request()->input('archived') == true)
                                <span class="px-6 py-4 text-gray-800">{{ $vacancy->title }}</span>
                            @else
                                <a class="text-blue-600 hover:text-blue-900 underline"
                                    href="{{ route('jobVacancies.show', $vacancy->id) }}">{{ $vacancy->title }}</a>
                            @endif
                        </td>

                        @if(auth()->user()->role == 'admin')
                        <td class="px-6 py-4 text-gray-800">
                            {{ $vacancy->company->name }}
                        </td>
                        @endif

                        <td class="px-6 py-4 text-gray-800">
                            {{ $vacancy->location }}
                        </td>

                        <td class="px-6 py-4 text-gray-800">
                            {{ $vacancy->type }}
                        </td>

                        <td class="px-6 py-4 text-gray-800">
                            $ {{number_format($vacancy->salary, 2)  }}
                        </td>


                        <!-- Action Buttons -->
                        <td>
                            <div class="flex space-x-1">
                                @if (request('archived') == 'true')
                                    <!-- Restore Button -->
                                    <form action="{{ route('jobVacancies.restore', $vacancy->id) }}" method="POST"
                                        class="inline-block"
                                        onsubmit="return confirm('Are you sure you want to restore this vacancy?');">
                                        @csrf
                                        <button type="submit" class="text-green-600 hover:text-green-900 ml-4">
                                            ♻️ Restore
                                        </button>
                                    </form>
                                @else
                                    <!-- View Button -->

                                    <!-- Edit Button -->
                                    <a href="{{ route('jobVacancies.edit', $vacancy->id) }}"
                                        class="text-blue-600 hover:text-blue-900 ">
                                        🖊️ Edit
                                    </a>

                                    <!-- Delete Button -->
                                    <form action="{{ route('jobVacancies.destroy', $vacancy->id) }}" method="POST"
                                        class="inline-block"
                                        onsubmit="return confirm('Are you sure you want to archive this vacancy?');">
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
                            No Job Vacancies found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">
        {{ $jobVacancies->links() }}
    </div>
</x-app-layout>
