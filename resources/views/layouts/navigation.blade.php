<nav x-data="{ open: false }" class="bg-white/95 backdrop-blur-md shadow-xl border-b border-gray-200/50 fixed w-full z-50">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20">
            <div class="flex">
                <!-- Logo -->
                <div class="flex justify-between items-center p-4 lg:p-6 bg-white shadow-sm">
            <div class="flex items-center space-x-4">
                <!-- Logo PLN diperbesar tanpa card putih -->
                <img src="{{ asset('images/pln_logo.png') }}" 
                     alt="PLN Logo" 
                     class="w-16 h-16 object-contain drop-shadow-md">
                <div>
                    <div class="font-bold text-blue-600 text-xl">PLN</div>
                    <div class="text-blue-400 text-base">Nusantara Power</div>
                </div>
            </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-2 sm:-my-px sm:ml-12 sm:flex items-center">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" 
                        class="text-gray-700 hover:text-blue-600 transition-all duration-300 font-semibold px-4 py-2 rounded-lg hover:bg-blue-50 border-b-2 border-transparent hover:border-blue-500 {{ request()->routeIs('dashboard') ? 'text-blue-600 bg-blue-50 border-blue-500' : '' }}">
                        {{ __('Beranda') }}
                    </x-nav-link>

                    @auth
                        <x-nav-link :href="route('pendaftaran.create')" :active="request()->routeIs('pendaftaran.*')" 
                            class="text-gray-700 hover:text-blue-600 transition-all duration-300 font-semibold px-4 py-2 rounded-lg hover:bg-blue-50 border-b-2 border-transparent hover:border-blue-500 {{ request()->routeIs('pendaftaran.*') ? 'text-blue-600 bg-blue-50 border-blue-500' : '' }}">
                            {{ __('Pendaftaran') }}
                        </x-nav-link>
                    @endauth
                    
                   

                    

                    
                    <x-nav-link :href="route('hasil')" :active="request()->routeIs('hasil')" 
                        class="text-gray-700 hover:text-blue-600 transition-all duration-300 font-semibold px-4 py-2 rounded-lg hover:bg-blue-50 border-b-2 border-transparent hover:border-blue-500 {{ request()->routeIs('hasil') ? 'text-blue-600 bg-blue-50 border-blue-500' : '' }}">
                        {{ __('Hasil') }}
                    </x-nav-link>

                     <x-nav-link :href="route('about')" :active="request()->routeIs('about')" 
                        class="text-gray-700 hover:text-blue-600 transition-all duration-300 font-semibold px-4 py-2 rounded-lg hover:bg-blue-50 border-b-2 border-transparent hover:border-blue-500 {{ request()->routeIs('timeline') ? 'text-blue-600 bg-blue-50 border-blue-500' : '' }}">
                        {{ __('About') }}
                    </x-nav-link>
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ml-6">
                @auth
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center px-4 py-3 border border-transparent text-sm leading-4 font-medium rounded-xl text-gray-700 bg-gray-100 hover:bg-gray-200 focus:outline-none transition ease-in-out duration-300 shadow-md hover:shadow-lg">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center shadow-lg">
                                        <span class="text-white font-bold text-sm">{{ substr(Auth::user()->name, 0, 1) }}</span>
                                    </div>
                                    <div class="text-left">
                                        <div class="font-semibold">{{ Auth::user()->name }}</div>
                                        <div class="text-xs text-gray-500">{{ Auth::user()->email }}</div>
                                    </div>
                                </div>

                                <div class="ml-2">
                                    <svg class="fill-current h-4 w-4 text-gray-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <div class="bg-white rounded-xl shadow-xl border border-gray-200">
                                <x-dropdown-link :href="route('profile.edit')" class="flex items-center px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-all duration-200">
                                    <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                                    </svg>
                                    {{ __('Profile') }}
                                </x-dropdown-link>

                                <div class="border-t border-gray-100"></div>

                                <!-- Authentication -->
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <x-dropdown-link :href="route('logout')" 
                                        onclick="event.preventDefault(); this.closest('form').submit();"
                                        class="flex items-center px-4 py-3 text-red-600 hover:bg-red-50 hover:text-red-700 transition-all duration-200">
                                        <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M3 3a1 1 0 00-1 1v12a1 1 0 102 0V4a1 1 0 00-1-1zm10.293 9.293a1 1 0 001.414 1.414l3-3a1 1 0 000-1.414l-3-3a1 1 0 10-1.414 1.414L14.586 9H7a1 1 0 100 2h7.586l-1.293 1.293z" clip-rule="evenodd"/>
                                        </svg>
                                        {{ __('Log Out') }}
                                    </x-dropdown-link>
                                </form>
                            </div>
                        </x-slot>
                    </x-dropdown>
                @else
                    <div class="flex items-center space-x-4">
                        <a href="{{ route('login') }}" 
                           class="text-gray-700 hover:text-blue-600 transition-all duration-300 font-semibold px-4 py-2 rounded-lg hover:bg-blue-50">
                            {{ __('Masuk') }}
                        </a>
                        <a href="{{ route('register') }}" 
                           class="bg-gradient-to-r from-blue-600 to-blue-700 text-white px-6 py-3 rounded-xl font-semibold hover:from-blue-700 hover:to-blue-800 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                            {{ __('Daftar') }}
                        </a>
                    </div>
                @endauth
            </div>

            <!-- Hamburger -->
            <div class="-mr-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-3 rounded-xl text-gray-700 hover:text-blue-600 hover:bg-blue-50 focus:outline-none focus:bg-blue-50 focus:text-blue-600 transition duration-200 ease-in-out">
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
        <div class="pt-2 pb-3 space-y-1 bg-white/95 backdrop-blur-md border-t border-gray-200">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" 
                class="text-gray-700 hover:text-blue-600 hover:bg-blue-50 transition-all duration-200 mx-2 rounded-lg {{ request()->routeIs('dashboard') ? 'text-blue-600 bg-blue-50' : '' }}">
                {{ __('Beranda') }}
            </x-responsive-nav-link>
            
            <x-responsive-nav-link :href="route('persyaratan')" :active="request()->routeIs('persyaratan')" 
                class="text-gray-700 hover:text-blue-600 hover:bg-blue-50 transition-all duration-200 mx-2 rounded-lg {{ request()->routeIs('persyaratan') ? 'text-blue-600 bg-blue-50' : '' }}">
                {{ __('Persyaratan') }}
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('timeline')" :active="request()->routeIs('timeline')" 
                class="text-gray-700 hover:text-blue-600 hover:bg-blue-50 transition-all duration-200 mx-2 rounded-lg {{ request()->routeIs('timeline') ? 'text-blue-600 bg-blue-50' : '' }}">
                {{ __('Timeline') }}
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('hasil')" :active="request()->routeIs('hasil')" 
                class="text-gray-700 hover:text-blue-600 hover:bg-blue-50 transition-all duration-200 mx-2 rounded-lg {{ request()->routeIs('hasil') ? 'text-blue-600 bg-blue-50' : '' }}">
                {{ __('Hasil') }}
            </x-responsive-nav-link>

            @auth
                <x-responsive-nav-link :href="route('pendaftaran.create')" :active="request()->routeIs('pendaftaran.*')" 
                    class="text-gray-700 hover:text-blue-600 hover:bg-blue-50 transition-all duration-200 mx-2 rounded-lg {{ request()->routeIs('pendaftaran.*') ? 'text-blue-600 bg-blue-50' : '' }}">
                    {{ __('Pendaftaran') }}
                </x-responsive-nav-link>
            @endauth
        </div>

        <!-- Responsive Settings Options -->
        @auth
            <div class="pt-4 pb-1 border-t border-gray-200 bg-white/95 backdrop-blur-md">
                <div class="px-4 mb-4">
                    <div class="flex items-center space-x-3 p-3 bg-blue-50 rounded-xl">
                        <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center shadow-lg">
                            <span class="text-white font-bold">{{ substr(Auth::user()->name, 0, 1) }}</span>
                        </div>
                        <div>
                            <div class="font-semibold text-gray-800">{{ Auth::user()->name }}</div>
                            <div class="text-sm text-gray-600">{{ Auth::user()->email }}</div>
                        </div>
                    </div>
                </div>

                <div class="space-y-1 px-2">
                    <x-responsive-nav-link :href="route('profile.edit')" 
                        class="text-gray-700 hover:text-blue-600 hover:bg-blue-50 transition-all duration-200 rounded-lg flex items-center">
                        <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                        </svg>
                        {{ __('Profile') }}
                    </x-responsive-nav-link>

                    <!-- Authentication -->
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-responsive-nav-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();"
                                class="text-red-600 hover:text-red-700 hover:bg-red-50 transition-all duration-200 rounded-lg flex items-center">
                            <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M3 3a1 1 0 00-1 1v12a1 1 0 102 0V4a1 1 0 00-1-1zm10.293 9.293a1 1 0 001.414 1.414l3-3a1 1 0 000-1.414l-3-3a1 1 0 10-1.414 1.414L14.586 9H7a1 1 0 100 2h7.586l-1.293 1.293z" clip-rule="evenodd"/>
                            </svg>
                            {{ __('Log Out') }}
                        </x-responsive-nav-link>
                    </form>
                </div>
            </div>
        @else
            <div class="pt-4 pb-1 border-t border-gray-200 bg-white/95 backdrop-blur-md">
                <div class="space-y-1 px-2">
                    <x-responsive-nav-link :href="route('login')" 
                        class="text-gray-700 hover:text-blue-600 hover:bg-blue-50 transition-all duration-200 rounded-lg">
                        {{ __('Masuk') }}
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('register')" 
                        class="text-blue-600 hover:text-blue-700 hover:bg-blue-50 font-semibold transition-all duration-200 rounded-lg bg-blue-50">
                        {{ __('Daftar') }}
                    </x-responsive-nav-link>
                </div>
            </div>
        @endauth
    </div>
</nav>


