
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'PLN Admin') }} - Admin Panel</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Livewire Styles -->
    @livewireStyles
</head>
<body class="font-sans antialiased bg-gray-50">
    <div class="min-h-screen">
        <!-- Mobile sidebar backdrop -->
        <div x-data="{ sidebarOpen: false }" class="relative">
            <!-- Mobile sidebar -->
            <div x-show="sidebarOpen" 
                 x-transition:enter="transition-opacity ease-linear duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition-opacity ease-linear duration-300"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="fixed inset-0 flex z-40 lg:hidden" role="dialog" aria-modal="true">
                
                <div @click="sidebarOpen = false" class="fixed inset-0 bg-gray-600 bg-opacity-75" aria-hidden="true"></div>
                
                <div x-show="sidebarOpen"
                     x-transition:enter="transition ease-in-out duration-300 transform"
                     x-transition:enter-start="-translate-x-full"
                     x-transition:enter-end="translate-x-0"
                     x-transition:leave="transition ease-in-out duration-300 transform"
                     x-transition:leave-start="translate-x-0"
                     x-transition:leave-end="-translate-x-full"
                     class="relative flex-1 flex flex-col max-w-xs w-full bg-white">
                    
                    <!-- Mobile Sidebar Content -->
                    <div class="flex-1 h-0 pt-5 pb-4 overflow-y-auto bg-gradient-to-b from-blue-800 to-blue-900">
                        <div class="flex-shrink-0 flex items-center px-4">
                            <div class="w-8 h-8 bg-white rounded-lg flex items-center justify-center">
                                <svg class="w-5 h-5 text-blue-800" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M6 6V5a3 3 0 013-3h2a3 3 0 013 3v1h2a2 2 0 012 2v3.57A22.952 22.952 0 0110 13a22.95 22.95 0 01-8-1.43V8a2 2 0 012-2h2zm2-1a1 1 0 011-1h2a1 1 0 011 1v1H8V5zm1 5a1 1 0 011-1h.01a1 1 0 110 2H10a1 1 0 01-1-1z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <h1 class="ml-2 text-white text-lg font-bold">PLN Admin</h1>
                        </div>
                        
                        <nav class="mt-5 px-2 space-y-1">
                            <!-- Dashboard -->
                            <a href="{{ route('admin.dashboard') }}" 
                               class="{{ request()->routeIs('admin.dashboard') ? 'bg-blue-900 text-white' : 'text-blue-200 hover:bg-blue-700 hover:text-white' }} group flex items-center px-2 py-2 text-base font-medium rounded-md">
                                <svg class="mr-4 h-6 w-6" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 10a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H4a1 1 0 01-1-1v-6zM14 9a1 1 0 00-1 1v6a1 1 0 001 1h2a1 1 0 001-1v-6a1 1 0 00-1-1h-2z"/>
                                </svg>
                                Dashboard
                            </a>

                            <!-- Pendaftaran Management -->
                            <a href="{{ route('admin.pendaftaranmanagement') }}" 
                               class="{{ request()->routeIs('admin.pendaftaranmanagement') ? 'bg-blue-900 text-white' : 'text-blue-200 hover:bg-blue-700 hover:text-white' }} group flex items-center px-2 py-2 text-base font-medium rounded-md">
                                <svg class="mr-4 h-6 w-6" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h8a2 2 0 012 2v12a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 0v12h8V4H6z" clip-rule="evenodd"/>
                                </svg>
                                Pendaftaran
                                <span class="ml-auto bg-red-600 text-white text-xs font-medium px-2 py-1 rounded-full">5</span>
                            </a>

                            <!-- User Management -->
                            <a href="{{ route('admin.users') }}" 
                               class="{{ request()->routeIs('admin.users') ? 'bg-blue-900 text-white' : 'text-blue-200 hover:bg-blue-700 hover:text-white' }} group flex items-center px-2 py-2 text-base font-medium rounded-md">
                                <svg class="mr-4 h-6 w-6" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"/>
                                </svg>
                                Users
                            </a>

                            <!-- Reports -->
                            <a href="{{ route('admin.reports') }}" 
                               class="{{ request()->routeIs('admin.reports') ? 'bg-blue-900 text-white' : 'text-blue-200 hover:bg-blue-700 hover:text-white' }} group flex items-center px-2 py-2 text-base font-medium rounded-md">
                                <svg class="mr-4 h-6 w-6" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M3 3a1 1 0 000 2v8a2 2 0 002 2h2.586l-1.293 1.293a1 1 0 101.414 1.414L10 15.414l2.293 2.293a1 1 0 001.414-1.414L12.414 15H15a2 2 0 002-2V5a1 1 0 100-2H3zm11.707 4.707a1 1 0 00-1.414-1.414L10 9.586 8.707 8.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                Reports
                            </a>

                            <!-- Admin Management (SuperAdmin only) -->
                            @if(auth()->id() === 3)
                                <a href="{{ route('admin.admins') }}" 
                                   class="{{ request()->routeIs('admin.admins') ? 'bg-blue-900 text-white' : 'text-blue-200 hover:bg-blue-700 hover:text-white' }} group flex items-center px-2 py-2 text-base font-medium rounded-md">
                                    <svg class="mr-4 h-6 w-6" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    Admin Management
                                </a>
                            @endif

                            <!-- Settings (removed) -->
                        </nav>
                    </div>

                    <div class="flex-shrink-0 flex border-t border-blue-700 p-4">
                        <div class="flex items-center w-full">
                            <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center">
                                <span class="text-white font-medium text-sm">{{ substr(auth()->user()->name, 0, 1) }}</span>
                            </div>
                            <div class="ml-3 flex-1">
                                <p class="text-sm font-medium text-white">{{ auth()->user()->name }}</p>
                                <p class="text-xs text-blue-200">{{ auth()->id() === 3 ? 'Super Admin' : 'Administrator' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Static sidebar for desktop -->
            <div class="hidden lg:flex lg:w-64 lg:flex-col lg:fixed lg:inset-y-0">
                <div class="flex flex-col flex-grow bg-gradient-to-b from-blue-800 to-blue-900 pt-5 pb-4 overflow-y-auto">
                    <!-- Logo -->
                    <div class="flex items-center flex-shrink-0 px-4 mb-8">
                        <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-blue-800" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M6 6V5a3 3 0 013-3h2a3 3 0 013 3v1h2a2 2 0 012 2v3.57A22.952 22.952 0 0110 13a22.95 22.95 0 01-8-1.43V8a2 2 0 012-2h2zm2-1a1 1 0 011-1h2a1 1 0 011 1v1H8V5zm1 5a1 1 0 011-1h.01a1 1 0 110 2H10a1 1 0 01-1-1z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <h1 class="text-white text-lg font-bold">PLN Admin</h1>
                            <p class="text-blue-200 text-xs">Management System</p>
                        </div>
                    </div>
                    
                    <!-- Navigation -->
                    <nav class="mt-5 flex-1 px-2 space-y-1">
                        <!-- Dashboard -->
                        <a href="{{ route('admin.dashboard') }}" 
                           class="{{ request()->routeIs('admin.dashboard') ? 'bg-blue-900 text-white' : 'text-blue-200 hover:bg-blue-700 hover:text-white' }} group flex items-center px-2 py-3 text-sm font-medium rounded-lg transition-colors">
                            <svg class="mr-3 h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 10a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H4a1 1 0 01-1-1v-6zM14 9a1 1 0 00-1 1v6a1 1 0 001 1h2a1 1 0 001-1v-6a1 1 0 00-1-1h-2z"/>
                            </svg>
                            <span>Dashboard</span>
                        </a>

                        <!-- Pendaftaran Management -->
                        <a href="{{ route('admin.pendaftaranmanagement') }}" 
                           class="{{ request()->routeIs('admin.pendaftaranmanagement') ? 'bg-blue-900 text-white' : 'text-blue-200 hover:bg-blue-700 hover:text-white' }} group flex items-center px-2 py-3 text-sm font-medium rounded-lg transition-colors">
                            <svg class="mr-3 h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h8a2 2 0 012 2v12a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 0v12h8V4H6z" clip-rule="evenodd"/>
                            </svg>
                            <span>Pendaftaran</span>
                            <span class="ml-auto bg-red-600 text-white text-xs font-medium px-2 py-1 rounded-full">5</span>
                        </a>

                        <!-- User Management -->
                        <a href="{{ route('admin.users') }}" 
                           class="{{ request()->routeIs('admin.users') ? 'bg-blue-900 text-white' : 'text-blue-200 hover:bg-blue-700 hover:text-white' }} group flex items-center px-2 py-3 text-sm font-medium rounded-lg transition-colors">
                            <svg class="mr-3 h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"/>
                            </svg>
                            <span>Users</span>
                        </a>

                        <!-- Reports -->
                        <a href="{{ route('admin.reports') }}" 
                           class="{{ request()->routeIs('admin.reports') ? 'bg-blue-900 text-white' : 'text-blue-200 hover:bg-blue-700 hover:text-white' }} group flex items-center px-2 py-3 text-sm font-medium rounded-lg transition-colors">
                            <svg class="mr-3 h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M3 3a1 1 0 000 2v8a2 2 0 002 2h2.586l-1.293 1.293a1 1 0 101.414 1.414L10 15.414l2.293 2.293a1 1 0 001.414-1.414L12.414 15H15a2 2 0 002-2V5a1 1 0 100-2H3zm11.707 4.707a1 1 0 00-1.414-1.414L10 9.586 8.707 8.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            <span>Reports</span>
                        </a>

                        <!-- Divider -->
                        <div class="border-t border-blue-700 my-4"></div>

                        <!-- Admin Management -->
                        @if(auth()->id() === 3)
                            <a href="{{ route('admin.admins') }}" 
                               class="{{ request()->routeIs('admin.admins') ? 'bg-blue-900 text-white' : 'text-blue-200 hover:bg-blue-700 hover:text-white' }} group flex items-center px-2 py-3 text-sm font-medium rounded-lg transition-colors">
                                <svg class="mr-3 h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span>Admin Management</span>
                                <span class="ml-auto bg-purple-600 text-white text-xs font-medium px-2 py-1 rounded-full">Super</span>
                            </a>
                        @endif

                        <!-- Settings removed -->
                    </nav>
                    
                    <!-- Footer Profile -->
                    <div class="flex-shrink-0 px-4 py-4 border-t border-blue-700">
                        <div class="flex items-center group">
                            <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center">
                                <span class="text-white font-medium text-sm">{{ substr(auth()->user()->name, 0, 1) }}</span>
                            </div>
                            <div class="ml-3 flex-1">
                                <p class="text-sm font-medium text-white">{{ auth()->user()->name }}</p>
                                <p class="text-xs text-blue-200">{{ auth()->id() === 3 ? 'Super Admin' : 'Administrator' }}</p>
                            </div>
                            <div class="ml-auto">
                                <form method="POST" action="{{ route('admin.logout') }}" class="inline">
                                    @csrf
                                    <button type="submit" class="text-blue-200 hover:text-white transition-colors">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M3 3a1 1 0 00-1 1v12a1 1 0 102 0V4a1 1 0 00-1-1zm10.293 9.293a1 1 0 001.414 1.414l3-3a1 1 0 000-1.414l-3-3a1 1 0 10-1.414 1.414L14.586 9H7a1 1 0 100 2h7.586l-1.293 1.293z" clip-rule="evenodd"/>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main content -->
            <div class="lg:pl-64 flex flex-col flex-1">
                <!-- Top navigation -->
                <header class="bg-white shadow-sm border-b border-gray-200">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <div class="flex justify-between h-16">
                            <!-- Left side - Mobile menu button -->
                            <div class="flex items-center">
                                <button @click="sidebarOpen = true" class="lg:hidden -ml-0.5 -mt-0.5 h-12 w-12 inline-flex items-center justify-center rounded-md text-gray-500 hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-blue-500">
                                    <span class="sr-only">Open sidebar</span>
                                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                                    </svg>
                                </button>
                                
                                <!-- Breadcrumb -->
                                <div class="hidden sm:flex sm:items-center sm:ml-6">
                                    <nav class="flex" aria-label="Breadcrumb">
                                        <ol class="flex items-center space-x-4">
                                            <li>
                                                <div>
                                                    <a href="{{ route('admin.dashboard') }}" class="text-gray-400 hover:text-gray-500 transition-colors">
                                                        <svg class="flex-shrink-0 h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                                                            <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z" />
                                                        </svg>
                                                        <span class="sr-only">Home</span>
                                                    </a>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="flex items-center">
                                                    <svg class="flex-shrink-0 h-5 w-5 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                                                    </svg>
                                                    <span class="ml-4 text-sm font-medium text-gray-500">
                                                        @if(request()->routeIs('admin.dashboard'))
                                                            Dashboard
                                                        @elseif(request()->routeIs('admin.pendaftaranmanagement'))
                                                            Pendaftaran Management
                                                        @elseif(request()->routeIs('admin.users'))
                                                            User Management
                                                        @elseif(request()->routeIs('admin.reports'))
                                                            Reports
                        
                                                        @elseif(request()->routeIs('admin.admins'))
                                                            Admin Management
                                                        @else
                                                            Admin Panel
                                                        @endif
                                                    </span>
                                                </div>
                                            </li>
                                        </ol>
                                    </nav>
                                </div>
                            </div>

                            <!-- Right side -->
                            <div class="flex items-center space-x-4">
                                <!-- Notifications -->
                                <div class="relative" x-data="{ open: false }">
                                    <button @click="open = !open" class="p-2 text-gray-400 hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 rounded-lg">
                                        <span class="sr-only">View notifications</span>
                                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                        </svg>
                                        <span class="absolute -top-1 -right-1 h-4 w-4 bg-red-500 text-white text-xs rounded-full flex items-center justify-center">5</span>
                                    </button>

                                    <!-- Notification dropdown -->
                                    <div x-show="open" @click.away="open = false" 
                                         x-transition:enter="transition ease-out duration-200"
                                         x-transition:enter-start="transform opacity-0 scale-95"
                                         x-transition:enter-end="transform opacity-100 scale-100"
                                         x-transition:leave="transition ease-in duration-75"
                                         x-transition:leave-start="transform opacity-100 scale-100"
                                         x-transition:leave-end="transform opacity-0 scale-95"
                                         class="absolute right-0 mt-2 w-80 bg-white rounded-md shadow-lg ring-1 ring-black ring-opacity-5 z-50">
                                        <div class="py-1">
                                            <div class="px-4 py-2 text-sm font-medium text-gray-900 border-b border-gray-200">
                                                Notifications
                                            </div>
                                            
                                            <a href="#" class="block px-4 py-3 hover:bg-gray-50 transition-colors">
                                                <div class="flex items-center">
                                                    <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                                                        <svg class="w-5 h-5 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                                            <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h8a2 2 0 012 2v12a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 0v12h8V4H6z" clip-rule="evenodd"/>
                                                        </svg>
                                                    </div>
                                                    <div class="ml-3 flex-1">
                                                        <p class="text-sm font-medium text-gray-900">Pendaftaran Baru</p>
                                                        <p class="text-sm text-gray-500 truncate">John Doe mendaftar magang</p>
                                                        <p class="text-xs text-gray-400">2 menit yang lalu</p>
                                                    </div>
                                                </div>
                                            </a>
                                            
                                            <div class="px-4 py-2 border-t border-gray-200">
                                                <a href="#" class="text-sm text-blue-600 hover:text-blue-800">
                                                    Lihat semua pendaftaran →
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Profile dropdown -->
                                <div class="relative" x-data="{ open: false }">
                                    <div>
                                        <button @click="open = !open" class="flex items-center max-w-xs bg-white rounded-full focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all">
                                            <span class="sr-only">Open user menu</span>
                                            <div class="w-8 h-8 bg-gradient-to-r from-blue-500 to-purple-600 rounded-full flex items-center justify-center">
                                                <span class="text-white text-sm font-medium">{{ substr(auth()->user()->name, 0, 1) }}</span>
                                            </div>
                                            <div class="ml-3 hidden md:block">
                                                <div class="text-sm font-medium text-gray-700">{{ auth()->user()->name }}</div>
                                                <div class="text-xs text-gray-500">{{ auth()->id() === 3 ? 'Super Admin' : 'Administrator' }}</div>
                                            </div>
                                            <svg class="ml-2 h-4 w-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                            </svg>
                                        </button>
                                    </div>

                                    <!-- Profile dropdown panel -->
                                    <div x-show="open" @click.away="open = false"
                                         x-transition:enter="transition ease-out duration-200"
                                         x-transition:enter-start="transform opacity-0 scale-95"
                                         x-transition:enter-end="transform opacity-100 scale-100"
                                         x-transition:leave="transition ease-in duration-75"
                                         x-transition:leave-start="transform opacity-100 scale-100"
                                         x-transition:leave-end="transform opacity-0 scale-95"
                                         class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg ring-1 ring-black ring-opacity-5 z-50">
                                        <div class="py-1">
                                            <div class="px-4 py-2 text-sm text-gray-900 border-b border-gray-200">
                                                <div class="font-medium">{{ auth()->user()->name }}</div>
                                                <div class="text-gray-500">{{ auth()->user()->email }}</div>
                                            </div>
                                            
                                            <a href="{{ route('admin.profile.edit') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                                <svg class="mr-3 h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-6-3a2 2 0 11-4 0 2 2 0 014 0zm-2 4a5 5 0 00-4.546 2.916A5.986 5.986 0 0010 16a5.986 5.986 0 004.546-2.084A5 5 0 0010 11z" clip-rule="evenodd"/>
                                                </svg>
                                                Profile
                                            </a>
                                            
                                            <!-- Settings link removed -->
                                            
                                            <div class="border-t border-gray-200"></div>
                                            
                                            <form method="POST" action="{{ route('admin.logout') }}">
                                                @csrf
                                                <button type="submit" class="flex items-center w-full px-4 py-2 text-sm text-red-700 hover:bg-red-50">
                                                    <svg class="mr-3 h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M3 3a1 1 0 00-1 1v12a1 1 0 102 0V4a1 1 0 00-1-1zm10.293 9.293a1 1 0 001.414 1.414l3-3a1 1 0 000-1.414l-3-3a1 1 0 10-1.414 1.414L14.586 9H7a1 1 0 100 2h7.586l-1.293 1.293z" clip-rule="evenodd"/>
                                                    </svg>
                                                    Logout
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </header>
                
                <!-- Page content -->
                <main class="flex-1">
                    {{ $slot }}
                </main>
            </div>
        </div>
    </div>

    <!-- Livewire Scripts -->
    @livewireScripts
    
    
</body>
</html>

