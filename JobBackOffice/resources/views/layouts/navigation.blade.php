<nav class="w-[250px] h-screen bg-white border-r-gray-200">
    <!-- Application Logo -->
    <div class="flex items-center px-6 border-b border-gray-200 py-4">
        <a href="{{ route('dashboard') }}" class="flex items-center space-x-2">
            <x-application-logo class="w-auto h-6 fill-current text-gray-800" />
            <span class="text-lg font-semibold text-gray-800 ">Shaghalni</span>
        </a>
    </div>

    <!-- Navigation Links -->
    <ul class="flex flex-col px-4 py-4 space-y-2">
        <x-nav-link href="{{ route('dashboard')}} " :active="request()->routeIs('dashboard')">
            Dashboard
        </x-nav-link>

        @if (auth()->user()->role == 'admin')
            <x-nav-link href="{{  route('companies.index')}} " :active="request()->routeIs('companies.index')">
                Companies
            </x-nav-link>
        @endif

        @if (auth()->user()->role == 'companyOwner')
            <x-nav-link href="{{  route('myCompany.show')}} " :active="request()->routeIs('myCompany.show')">
                My Company
            </x-nav-link>
        @endif

        <x-nav-link href="{{  route('jobApplications.index') }}" :active="request()->routeIs('jobApplications.index')">
            Job Applications
        </x-nav-link>

        @if(auth()->user()->role == 'admin')
            <x-nav-link href="{{  route('jobCategories.index') }}" :active="request()->routeIs('jobCategories.index')">
                Job Categories
            </x-nav-link>
        @endif
        <x-nav-link href="{{route('jobVacancies.index') }}" :active="request()->routeIs('jobVacancies.index')">
            Job Vacancies
        </x-nav-link>

        @if(auth()->user()->role == 'admin')
            <x-nav-link href="{{route('users.index') }}" :active="request()->routeIs('users.index')">
                Users
            </x-nav-link>
        @endif
        <hr />

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <x-nav-link class="text-red-500" href="{{ route('logout') }}" onclick="event.preventDefault();
                                            this.closest('form').submit();">
                {{ __('Log Out') }}
            </x-nav-link>
        </form>
    </ul>
</nav>
