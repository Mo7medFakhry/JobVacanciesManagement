<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('jobCategory') }} {{ request('archived') == 'true' ? 'Archived' : '' }}
        </h2>
    </x-slot>

    <div class="overflow-x-auto p-6">
        <x-toast-notification />
        <!-- Archived Category Button -->
        <div class="flex justify-end items-center space-x-2">
            <div>
                @if (request('archived') == 'true')
                    <!-- Active Job Categories Button -->
                    <a href="{{ route('jobCategories.index') }}"
                        class="inline-flex items-center px-4 py-2 bg-black text-white rounded-md hover:bg-black">
                        View Active Categories
                    </a>
                @else
                    <a href="{{ route('jobCategories.index', ['archived' => 'true']) }}"
                        class="inline-flex items-center px-4 py-2 bg-black text-white rounded-md hover:bg-black">
                        View Archived Categories
                    </a>
                @endif

                <!-- Add Category Button -->
                <a href="{{ route('jobCategories.create') }}"
                    class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                    Add Job Category
                </a>
            </div>
        </div>
        <!-- JobCategory Table -->
        <table class="min-w-full divide-y divide-gray-200 rounded-lg shadow mt-4 bg-white">
            <thead>
                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Category Name</th>
                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Actions</th>
            </thead>
            <tbody>
                @forelse ($categories as $category)
                    <tr class="border-b">
                        <td class="px-6 py-4 text-gray-800">
                            {{ $category->name }}
                        </td>

                        <!-- Action Buttons -->
                        <td>
                            <div class="flex space-x-1">
                                @if (request('archived') == 'true')
                                    <!-- Restore Button -->
                                    <form action="{{ route('jobCategories.restore', $category->id) }}" method="POST"
                                        class="inline-block"
                                        onsubmit="return confirm('Are you sure you want to restore this category?');">
                                        @csrf
                                        <button type="submit" class="text-green-600 hover:text-green-900 ml-4">
                                            ♻️ Restore
                                        </button>
                                    </form>
                                @else
                                    <!-- View Button -->

                                    <!-- Edit Button -->
                                    <a href="{{ route('jobCategories.edit', $category->id) }}"
                                        class="text-blue-600 hover:text-blue-900 ">
                                        🖊️ Edit
                                    </a>

                                    <!-- Delete Button -->
                                    <form action="{{ route('jobCategories.destroy', $category->id) }}" method="POST"
                                        class="inline-block"
                                        onsubmit="return confirm('Are you sure you want to archive this category?');">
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
                            No Job Categories found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">
        {{ $categories->links() }}
    </div>
</x-app-layout>
