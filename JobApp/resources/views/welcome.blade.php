<x-main-layout title="Shaghalni - Find your dream job">
    <div x-data="{ show: false }" x-init="setTimeout(() => show = true, 500)">
        <div class="inline-flex items-center mb-2" x-cloak x-show="show"
            x-transition:enter="transition ease-out duration-1000"
            x-transition:enter-start="opacity-0 transform scale-90"
            x-transition:enter-end="opacity-100 transform scale-100">
            <h4 class="text-sm text-white/60 text-center rounded-full bg-white/10 px-4 py-1 w-fit">Shaghalni</h4>
        </div>
    </div>

    <div x-data="{ show: false }" x-init="setTimeout(() => show = true, 500)">
        <div x-cloak x-show="show" x-transition:enter="transition ease-out duration-1000"
            x-transition:enter-start="opacity-0 transform scale-90"
            x-transition:enter-end="opacity-100 transform scale-100">
            <h1 class="text-4xl sm:text-6xl md:text-8xl font-bold tracking-tight mb-6">
                <span class="text-white">
                    Find your
                </span><br />
                <span class="text-white/60 font-serif italic">
                    Dream job
                </span>
            </h1>
        </div>
    </div>

    <div class="mb-6" x-data="{ show: false }" x-init="setTimeout(() => show = true, 500)">
        <div x-cloak x-show="show" x-transition:enter="transition ease-out duration-1000"
            x-transition:enter-start="opacity-0 transform scale-90"
            x-transition:enter-end="opacity-100 transform scale-100">
            <p class="text-white/60 max-w-xl mb-8">
                Discover thousands of job opportunities from top companies. Your dream job is just a click away.
            </p>
        </div>
    </div>

    <div x-data="{ show: false }" x-init="setTimeout(() => show = true, 500)">
        <div x-cloak x-show="show" x-transition:enter="transition ease-out duration-1000"
            x-transition:enter-start="opacity-0 transform scale-90"
            x-transition:enter-end="opacity-100 transform scale-100">
            <a href="{{ route('register') }}"
                class="inline-block bg-white/10 hover:bg-white/20 text-white font-medium py-2 px-6 rounded-full transition duration-300">
                Create An account
            </a>
            <a href="{{ route('login') }}"
                class="inline-block bg-gradient-to-r from-indigo-500 to-rose-500 text-white font-medium py-2 px-6 rounded-full transition duration-300">
                Login
            </a>
        </div>
    </div>
</x-main-layout>
