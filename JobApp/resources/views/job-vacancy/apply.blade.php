<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ $jobVacancy->title }} - Apply
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="bg-black shadow-lg rounded-lg p-6 max-w-7xl  mx-auto">
            <a href="{{ route('jobVacancies.show' , $jobVacancy->id) }}" class="text-blue-400 hover:underline mb-6 inline-block">
                ← Back to Job Details
            </a>

            <div class="border-b border-white/10 pb-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-bold text-white">{{ $jobVacancy->title }}</h1>
                        <p class="text-gray-400">{{ $jobVacancy->company->name }}</p>
                        <div class="flex items-center gap-2">
                            <p class=" text-sm text-gray-400">{{ $jobVacancy->location}}</p>
                            <p class=" text-sm text-gray-400">.</p>
                            <p class="text-sm text-gray-400">{{ '$' . number_format($jobVacancy->salary) }}</p>
                            <p class="text-sm bg-indigo-500 text-white p-2 rounded-lg">{{ $jobVacancy->type }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <form action="{{ route('jobVacancies.processApply' , $jobVacancy->id) }}" method="POST" enctype="multipart/form-data"
                class="mt-6 space-y-6">
                @csrf

                @if ($errors->any())
                <div class="mb-4 p-4 bg-red-500 border border-red-600 text-white rounded">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif


                <!-- Resume Selection -->
                <div>
                    <h3 class="text-xl font-semibold text-white mb-4">Choose Your Resume</h3>

                    <div>
                        <x-input-label for="resume" value="Select from your existing resumes:" class="text-white" />
                        <!-- List of Resumes -->
                        <div class="space-y-3 mt-2">
                            @forelse ($resumes as $resume)
                            <div class="flex items-center gap-2">
                                <input type="radio" name="resume_option" value="{{ $resume->id }}" id="{{ $resume->id }}" class="ml-4">
                                <x-input-label for="{{ $resume->id }}" class="text-white cursor-pointer">
                                    {{ $resume->filename }}
                                    <span class="text-gray-400 text-sm">(Last Updated: {{ $resume->updated_at->format('M d, Y') }})</span>
                                </x-input-label>
                            </div>
                            @empty
                            <p class="text-gray-400 text-sm">No resumes found.</p>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Upload New Resume -->
                <div x-data="{fileName: '' ,hasError: {{ $errors->has('resume_file') ? 'true' : 'false' }} }">
                    <div class="flex items-center">
                        <input  x-ref="newResumeRadio" type="radio" name="resume_option" value="new_resume" id="new_resume" class="ml-4">
                        <x-input-label for="new_resume" value="upload a new resume:" class="text-white cursor-pointer" />
                    </div>

                    <div class="flex items-center">
                        <div class="flex-1">
                            <label class="block text-white cursor-pointer" for="new_resume_file">
                                <div class="border-2 border-dashed border-gray-600 rounded-lg p-4 hover:border-blue-800 transition"
                                    :class="{ 'border-blue-700': fileName ,'border-red-500': hasError }">
                                    <input @change="fileName = $event.target.files[0].name;$ref.newResumeRadio.checked = true" type="file" name="resume_file" id="new_resume_file" class="hidden" accept=".pdf" />
                                    <div class="text-center">

                                        <template x-if="!fileName">
                                            <p class="text-gray-400"> Click to upload or drag and drop your resume here.</p>
                                        </template>

                                        <template x-if="fileName">
                                            <div>
                                                <p x-text="fileName" class="mt-2 text-blue-400"></p>
                                                <p class="text-gray-400 text-sm mt-1">Click to Change resume here.</p>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="mt-6">
                    <x-primary-button class="w-full">
                        Apply Now
                    </x-primary-button>
                </div>
            </form>

        </div>

    </div>
</x-app-layout>
