<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Applicant Status') }}
        </h2>
    </x-slot>

    <div class="overflow-x-auto p-6">
        <div class="max-w-2xl mx-auto p-6 bg-white rounded-lg shadow-md">
            <form method="POST"
                action="{{ route('jobApplications.update', ['jobApplication' => $jobApplication->id, 'redirectToList' => request()->query('redirectToList')]) }}">
                @csrf
                @method('PUT')
                <!-- job Application Details -->
                <div class="mb-4 bg-gray-100 p-4 rounded-lg border border-gray-400 shadow-sm">
                    <h3 class="text-lg font-semibold">Job Application Details</h3>
                    <div class="mb-4">
                        <label for="title" class="block text-gray-700 font-bold mb-2">Applicant Name</label>
                        <span>{{ $jobApplication->user->name }}</span>
                    </div>

                    <div class="mb-4">
                        <label for="location" class="block text-gray-700 font-bold mb-2">Job Vacancy</label>
                        <span>{{ $jobApplication->jobVacancy->title }}</span>
                    </div>

                    <div class="mb-4">
                        <label for="type" class="block text-gray-700 font-bold mb-2">Company</label>
                        <span>{{ $jobApplication->jobVacancy->company->name }}</span>
                    </div>

                    <div class="mb-4">
                        <label for="type" class="block text-gray-700 font-bold mb-2">Ai Generated Feedback</label>
                        <span>{{ $jobApplication->aiGeneratedFeedback }}</span>
                    </div>

                    <div class="mb-4">
                        <label for="type" class="block text-gray-700 font-bold mb-2">Ai Generated Score</label>
                        <span>{{ $jobApplication->aiGeneratedScore }}</span>
                    </div>
                    <div class="mb-4">
                        <label for="status" class="block text-gray-700 font-bold mb-2">Status</label>
                        <select name="status" id="status"
                            class="w-full px-3 py-2 border rounded-lg @error('status') border-red-500 @enderror">
                            <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="rejected" {{ old('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                            <option value="accepted" {{ old('status') == 'accepted' ? 'selected' : '' }}>Accepted</option>
                        </select>
                        @error('status')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                </div>
                <div class="flex justify-end space-x-4">
                    <!-- Cancel and back to home index -->
                    <a href="{{ route('jobApplications.index') }}"
                        class="inline-flex items-center justify-center bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline mr-2">
                        Cancel
                    </a>

                    <button type="submit"
                        class="inline-flex items-center justify-center bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                        Update Job Application
                    </button>
                </div>
            </form>

        </div>
    </div>
</x-app-layout>
