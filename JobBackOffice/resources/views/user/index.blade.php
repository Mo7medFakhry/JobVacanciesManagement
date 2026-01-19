<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Users') }} {{ request('archived') == 'true' ? 'Archived' : '' }}
        </h2>
    </x-slot>

    <div class="overflow-x-auto p-6">
        <x-toast-notification />
        <!-- Archived Users Button -->
        <div class="flex justify-end items-center space-x-2">
            <div>
                @if (request('archived') == 'true')
                    <!-- Active Users Button -->
                    <a href="{{ route('users.index') }}"
                        class="inline-flex items-center px-4 py-2 bg-black text-white rounded-md hover:bg-black">
                        View Active Users
                    </a>
                @else
                    <a href="{{ route('users.index', ['archived' => 'true']) }}"
                        class="inline-flex items-center px-4 py-2 bg-black text-white rounded-md hover:bg-black">
                        View Archived Users
                    </a>
                @endif
            </div>
        </div>
        <!-- Users Table -->
        <table class="min-w-full divide-y divide-gray-200 rounded-lg shadow mt-4 bg-white">
            <thead>
                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Name</th>
                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Email</th>
                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Role</th>
                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Actions</th>
            </thead>
            <tbody>
                @forelse ($users as $user)
                    <tr class="border-b">
                        <td class="px-6 py-4 text-gray-800">
                            <span class="px-6 py-4 text-gray-800">{{ $user->name }}</span>
                        </td>

                        <td class="px-6 py-4 text-gray-800">
                            {{ $user->email }}
                        </td>

                        <td class="px-6 py-4 text-gray-800">
                            {{ $user->role }}
                        </td>

                        <!-- Action Buttons -->
                        <td>
                            <div class="flex space-x-1">
                                @if (request('archived') == 'true')
                                    <!-- Restore Button -->
                                    <form action="{{ route('users.restore', $user->id) }}" method="POST" class="inline-block"
                                        onsubmit="return confirm('Are you sure you want to restore this user?');">
                                        @csrf
                                        <button type="submit" class="text-green-600 hover:text-green-900 ml-4">
                                            ♻️ Restore
                                        </button>
                                    </form>
                                @else
                                    <!-- View Button -->

                                    <!-- If Admin don't allow edit and delete -->
                                    <!-- Edit Button -->
                                    @if ($user->role != 'admin')
                                        <a href="{{ route('users.edit', $user->id) }}" class="text-blue-600 hover:text-blue-900 ">
                                            🖊️ Edit
                                        </a>

                                        <!-- Delete Button -->
                                        <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="inline-block"
                                            onsubmit="return confirm('Are you sure you want to archive this user?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900 ml-4">
                                                🗃️ Archive
                                            </button>
                                        </form>
                                    @endif
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="2" class="px-6 py-4 text-center text-gray-500">
                            No Job Users found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">
        {{ $users->links() }}
    </div>
</x-app-layout>
