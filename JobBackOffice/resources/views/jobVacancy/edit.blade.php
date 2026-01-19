<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Job Vacancy') }}
        </h2>
    </x-slot>

    <div class="overflow-x-auto p-6">
        <div class="max-w-2xl mx-auto p-6 bg-white rounded-lg shadow-md">
            <form method="POST" action="{{ route('jobVacancies.update' , ['jobVacancy' => $jobVacancy->id , 'redirectToList' => request()->query('redirectToList')]) }}">
                @csrf
                @method('PUT')
                <!-- job vacancy Details -->
                <div class="mb-4 bg-gray-100 p-4 rounded-lg border border-gray-400 shadow-sm">
                    <h3 class="text-lg font-semibold">Job Vacancy Details</h3>
                    <p>Enter The Job Vacancy Details</p>

                    <div class="mb-4">
                        <label for="title" class="block text-gray-700 font-bold mb-2">Job vacancy Title</label>
                        <input type="text" name="title" id="title"
                            class="w-full px-3 py-2 border rounded-lg @error('title') border-red-500 @enderror"
                            value="{{ old('title' , $jobVacancy->title) }}">
                        @error('title')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="location" class="block text-gray-700 font-bold mb-2">Location</label>
                        <input type="text" name="location" id="location"
                            class="w-full px-3 py-2 border rounded-lg @error('location') border-red-500 @enderror"
                            value="{{ old('location' , $jobVacancy->location) }}">
                        @error('location')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="type" class="block text-gray-700 font-bold mb-2">Type</label>
                        <select name="type" id="type"
                            class="w-full px-3 py-2 border rounded-lg @error('type') border-red-500 @enderror">
                            <option value="full-time" {{ old('type') == 'full-time' ? 'selected' : '' }}>Full-Time
                            </option>
                            <option value="hybrid" {{ old('type') == 'hybrid' ? 'selected' : '' }}>Hybrid</option>
                            <option value="contract" {{ old('type') == 'contract' ? 'selected' : '' }}>Contract</option>
                            <option value="remote" {{ old('type') == 'remote' ? 'selected' : '' }}>Remote</option>
                        </select>
                        @error('type')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="salary" class="block text-gray-700 font-bold mb-2">Expected Salary</label>
                        <input type="text" name="salary" id="salary"
                            class="w-full px-3 py-2 border rounded-lg @error('salary') border-red-500 @enderror"
                            value="{{ old('salary' , $jobVacancy->salary) }}">
                        @error('salary')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="companyId" class="block text-gray-700 font-bold mb-2">Company</label>
                        <select name="companyId" id="companyId"
                            class="w-full px-3 py-2 border rounded-lg @error('companyId') border-red-500 @enderror">
                            @foreach ($companies as $company)
                                <option value="{{ $company->id }}" {{ old('companyId') == $company->id ? 'selected' : '' }}>
                                    {{ $company->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('companyId')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="jobCategoryId" class="block text-gray-700 font-bold mb-2">Job Category</label>
                        <select name="jobCategoryId" id="jobCategoryId"
                            class="w-full px-3 py-2 border rounded-lg @error('jobCategoryId') border-red-500 @enderror">
                            @foreach ($categories as $jobCategory)
                                <option value="{{ $jobCategory->id }}" {{ old('jobCategoryId') == $jobCategory->id ? 'selected' : '' }}>
                                    {{ $jobCategory->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('jobCategoryId')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="description" class="block text-gray-700 font-bold mb-2">Description</label>
                        <textarea name="description" id="description"
                            class="w-full px-3 py-2 border rounded-lg @error('description') border-red-500 @enderror"
                            rows="4">{{ old('description' , $jobVacancy->description) }}</textarea>
                        @error('description')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                <div class="flex justify-end space-x-4">
                    <!-- Cancel and back to home index -->
                    <a href="{{ route('jobVacancies.index') }}"
                        class="inline-flex items-center justify-center bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline mr-2">
                        Cancel
                    </a>

                    <button type="submit"
                        class="inline-flex items-center justify-center bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                        Update Job Vacancy
                    </button>
                </div>
            </form>

        </div>
    </div>
</x-app-layout>
