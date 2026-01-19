<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="bg-black shadow-lg rounded-lg p-6 max-w-7xl  mx-auto">
            <h3 class="text-white text-2xl font-semibold mb-6">
                {{ __('Welcome Back ,') }} {{ Auth::user()->name }} {{ __('!') }}
            </h3>

            <!-- Search and Filters -->
            <div class="flex items-center justify-between">
                <!-- Search Bar -->
                <form method="get" action="{{ route('dashboard') }}" class="flex items-center justify-center w-1/4">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search jobs..."
                        class="w-full p-2 rounded-l-lg bg-gray-800 text-white">
                    <button type="submit" class=" bg-indigo-500 text-white rounded-r-lg p-2 border border-indigo-500">
                        Search
                    </button>

                    @if(request('filter'))
                        <input type="hidden" name="filter" value="{{ request('filter') }}">
                    @endif

                    @if(request('search'))
                        <a href="{{ route('dashboard', ['filter' => request('filter')]) }}"
                            class=" text-white p-2 rounded-lg ml-2">Clear</a>
                    @endif
                </form>

                <!-- Filters -->
                <div class="flex space-x-2">
                    <a href="{{ route('dashboard', ['filter' => 'full-time', 'search' => request('search')]) }}"
                        class="bg-indigo-500 text-white p-2 rounded-lg">Full-Time</a>
                    <a href="{{ route('dashboard', ['filter' => 'remote', 'search' => request('search')]) }}"
                        class="bg-indigo-500 text-white p-2 rounded-lg">Remote</a>
                    <a href="{{ route('dashboard', ['filter' => 'hybrid', 'search' => request('search')]) }}"
                        class="bg-indigo-500 text-white p-2 rounded-lg">Hybrid</a>
                    <a href="{{ route('dashboard', ['filter' => 'contract', 'search' => request('search')]) }}"
                        class="bg-indigo-500 text-white p-2 rounded-lg">Contract</a>

                    @if(request('filter'))
                        <a href="{{ route('dashboard', ['search' => request('search')]) }}"
                            class="text-white p-2 rounded-lg ml-2">Clear Filter</a>
                    @endif
                </div>
            </div>

            <!-- Job Listings -->
            <div class="space-y-4 mt-6">
                @forelse ($data as $job)
                    <div class="border-b border-white/10 pb-4 flex justify-between items-center">
                        <!--job Item  -->
                        <div>
                            <a href="{{ route('jobVacancies.show', $job->id) }}"
                                class="text-lg font-semibold text-blue-400 hover:underline">{{ $job->title }}</a>
                            <p class="text-sm text-white">{{ $job->company->name }} - {{ $job->location }}</p>
                            <p class="text-sm text-white">Salary: {{'$' . number_format($job->salary)  }} / Year</p>
                        </div>
                        <span class="bg-blue-500 text-white p-2 rounded-lg"> {{ $job->type }}</span>
                    </div>
                @empty
                    <p class="text-white">No job listings found.</p>
                @endforelse
            </div>
            <!-- Pagination -->
            <div class="mt-6">
                {{ $data->links() }}
            </div>
        </div>
</x-app-layout>
