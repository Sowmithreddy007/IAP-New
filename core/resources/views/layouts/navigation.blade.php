<nav x-data="{ open: false }" class="bg-claude-50/80 backdrop-blur-md border-b border-claude-200 sticky top-0 z-50">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="font-bold tracking-tight text-xl text-claude-900">
                        SPECANCIENS
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    @auth
                        <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                            {{ __('Dashboard') }}
                        </x-nav-link>
                        @if(Auth::user()->role === 'admin')
                            <x-nav-link :href="route('admin.users')" :active="request()->routeIs('admin.users')">
                                {{ __('Manage Users') }}
                            </x-nav-link>
                            <x-nav-link :href="route('admin.roadmaps.index')" :active="request()->routeIs('admin.roadmaps.*')">
                                {{ __('Manage Roadmaps') }}
                            </x-nav-link>
                            <x-nav-link :href="route('admin.trends.index')" :active="request()->routeIs('admin.trends.*')">
                                {{ __('AI Trends') }}
                            </x-nav-link>
                            <x-nav-link :href="route('admin.suggestions.index')" :active="request()->routeIs('admin.suggestions.*')">
                                {{ __('AI Suggestions') }}
                            </x-nav-link>
                            <x-nav-link :href="route('admin.events.index')" :active="request()->routeIs('admin.events.*')">
                                {{ __('Manage Events') }}
                            </x-nav-link>
                        @endif
                        @if(Auth::user()->status === 'approved')
                            <x-nav-link :href="route('events.index')" :active="request()->routeIs('events.index')">
                                {{ __('Upcoming Sessions') }}
                            </x-nav-link>
                            <x-nav-link :href="route('proposals.index')" :active="request()->routeIs('proposals.*')">
                                {{ __('Session Voting') }}
                            </x-nav-link>
                        @endif
                    @else
                        <x-nav-link :href="route('home')" :active="request()->routeIs('home')">
                            {{ __('Home') }}
                        </x-nav-link>
                        <a href="https://www.cb.specanciens.com/mentors" target="_blank" class="inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-claude-800 hover:text-claude-900 hover:border-claude-300 focus:outline-none focus:text-claude-900 focus:border-claude-300 transition duration-150 ease-in-out">
                            {{ __('Mentors') }}
                        </a>
                    @endauth
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                @auth
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded text-claude-800 hover:text-claude-900 focus:outline-none transition ease-in-out duration-150">
                                <div>{{ Auth::user()->name }}</div>

                                <div class="ms-1">
                                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile.edit')">
                                {{ __('Profile') }}
                            </x-dropdown-link>

                            <!-- Authentication -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf

                                <x-dropdown-link :href="route('logout')"
                                        onclick="event.preventDefault();
                                                    this.closest('form').submit();">
                                    {{ __('Log Out') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @else
                    <div class="flex items-center space-x-4">
                        <a href="{{ route('login') }}" class="text-sm font-medium text-claude-800 hover:text-claude-900 transition">Log in</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn-primary">Register</a>
                        @endif
                    </div>
                @endauth
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            @auth
                <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                    {{ __('Dashboard') }}
                </x-responsive-nav-link>
                @if(Auth::user()->role === 'admin')
                    <x-responsive-nav-link :href="route('admin.users')" :active="request()->routeIs('admin.users')">
                        {{ __('Manage Users') }}
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('admin.roadmaps.index')" :active="request()->routeIs('admin.roadmaps.*')">
                        {{ __('Manage Roadmaps') }}
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('admin.trends.index')" :active="request()->routeIs('admin.trends.*')">
                        {{ __('AI Trends') }}
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('admin.suggestions.index')" :active="request()->routeIs('admin.suggestions.*')">
                        {{ __('AI Suggestions') }}
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('admin.events.index')" :active="request()->routeIs('admin.events.*')">
                        {{ __('Manage Events') }}
                    </x-responsive-nav-link>
                @endif
                @if(Auth::user()->status === 'approved')
                    <x-responsive-nav-link :href="route('events.index')" :active="request()->routeIs('events.index')">
                        {{ __('Upcoming Sessions') }}
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('proposals.index')" :active="request()->routeIs('proposals.*')">
                        {{ __('Session Voting') }}
                    </x-responsive-nav-link>
                @endif
            @else
                <x-responsive-nav-link :href="route('home')" :active="request()->routeIs('home')">
                    {{ __('Home') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link href="https://www.cb.specanciens.com/mentors" target="_blank">
                    {{ __('Mentors') }}
                </x-responsive-nav-link>
            @endauth
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-claude-200">
            @auth
                <div class="px-4">
                    <div class="font-semibold text-base text-claude-900">{{ Auth::user()->name }}</div>
                    <div class="text-sm text-claude-800">{{ Auth::user()->email }}</div>
                </div>

                <div class="mt-3 space-y-1">
                    <x-responsive-nav-link :href="route('profile.edit')">
                        {{ __('Profile') }}
                    </x-responsive-nav-link>

                    <!-- Authentication -->
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <x-responsive-nav-link :href="route('logout')"
                                onclick="event.preventDefault();
                                            this.closest('form').submit();">
                            {{ __('Log Out') }}
                        </x-responsive-nav-link>
                    </form>
                </div>
            @else
                <div class="px-4 py-2 space-y-2">
                    <a href="{{ route('login') }}" class="block text-sm font-medium text-claude-800 hover:text-claude-900 transition">Log in</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="block text-sm font-medium text-claude-800 hover:text-claude-900 transition">Register</a>
                    @endif
                </div>
            @endauth
        </div>
    </div>
</nav>
