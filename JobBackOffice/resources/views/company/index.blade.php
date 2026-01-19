<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('company') }}
        </h2>
    </x-slot>

    <div class="overflow-x-auto p-6">
        <x-toast-notification />
        <!-- Archived Company Button -->
        <div class="flex justify-end items-center space-x-2">
            <div>
                @if (request('archived') == 'true')
                    <!-- Active Job Companies Button -->
                    <a href="{{ route('companies.index') }}"
                        class="inline-flex items-center px-4 py-2 bg-black text-white rounded-md hover:bg-black">
                        View Active Companies
                    </a>
                @else
                    <a href="{{ route('companies.index', ['archived' => 'true']) }}"
                        class="inline-flex items-center px-4 py-2 bg-black text-white rounded-md hover:bg-black">
                        View Archived Companies
                    </a>
                @endif

                <!-- Add Company Button -->
                <a href="{{ route('companies.create') }}"
                    class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                    Add Job Company
                </a>
            </div>
        </div>
        <!-- JobCompany Table -->
        <table class="min-w-full divide-y divide-gray-200 rounded-lg shadow mt-4 bg-white">
            <thead>
                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Company Name</th>
                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Address</th>
                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Industry</th>
                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Website</th>
                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Actions</th>
            </thead>
            <tbody>
                @forelse ($companies as $Company)
                    <tr class="border-b">
                        <td class="px-6 py-4 text-gray-800">
                            @if(request()->input('archived') == true)
                                <span class="px-6 py-4 text-gray-800">{{ $Company->name }}</span>
                            @else
                                <a class="text-blue-600 hover:text-blue-900 underline"
                                    href="{{ route('companies.show', $Company->id) }}">{{ $Company->name }}</a>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-gray-800">{{ $Company->address }}</td>
                        <td class="px-6 py-4 text-gray-800">{{ $Company->industry }}</td>
                        <td class="px-6 py-4 text-gray-800">{{ $Company->website }}</td>

                        <!-- Action Buttons -->
                        <td>
                            <div class="flex justify-end items-center space-x-2 mt-4">
                                @if (request('archived') == 'true')
                                    <!-- Restore Button -->
                                    <form action="{{ route('companies.restore', $Company->id) }}" method="POST"
                                        class="inline-block"
                                        onsubmit="return confirm('Are you sure you want to restore this Company?');">
                                        @csrf
                                        <button type="submit" class="text-green-600 hover:text-green-900 ml-4">
                                            ♻️ Restore
                                        </button>
                                    </form>
                                @else
                                    <!-- View Button -->

                                    <!-- Edit Button -->
                                    <a href="{{ route('companies.edit', $Company->id) }}"
                                        class="text-blue-600 hover:text-blue-900 ">
                                        🖊️ Edit
                                    </a>

                                    <!-- Delete Button -->
                                    <form action="{{ route('companies.destroy', $Company->id) }}" method="POST"
                                        class="inline-block"
                                        onsubmit="return confirm('Are you sure you want to archive this Company?');">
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
                            No Job companies found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">
        {{ $companies->links() }}
    </div>
</x-app-layout>
