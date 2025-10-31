<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Scripts and Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <!-- The main Alpine component that controls the state of the sidebar and the current content section -->
        <div x-data="{ 
                sidebarOpen: true, 
                currentSection: '{{ request()->query('section', 'dashboard') }}'
             }" 
             class="min-h-screen bg-gray-100 dark:bg-gray-900">
            
            <!-- START: Sidebar -->
            <aside 
                class="bg-white dark:bg-gray-800 text-gray-500 dark:text-gray-300 flex-shrink-0 flex flex-col transition-all duration-300 z-20 fixed inset-y-0 left-0"
                :class="{'w-64': sidebarOpen, 'w-20': !sidebarOpen}"
                >
                
                <!-- Logo Section -->
                <div class="h-16 flex items-center justify-center border-b dark:border-gray-700 flex-shrink-0 px-4">
                    <a href="#" @click.prevent="currentSection = 'dashboard'" class="transition-opacity duration-200" :class="{'opacity-100': sidebarOpen, 'opacity-0': !sidebarOpen}">
                        <div class="flex items-center">
                            <img src="{{ asset('logo.png') }}" alt="Logo" class="h-8 w-auto">
                            <span class="ml-2 text-xl font-bold text-gray-800 dark:text-white">Startup Mind</span>
                        </div>
                    </a>
                    <a href="#" @click.prevent="currentSection = 'dashboard'" class="transition-opacity duration-200" :class="{'opacity-100': !sidebarOpen, 'opacity-0': sidebarOpen}">
                        <img src="{{ asset('logo.png') }}" alt="Logo" class="h-8 w-auto">
                    </a>
                </div>

                <!-- Navigation Links -->
                <nav class="flex-grow p-4 overflow-y-auto space-y-2">
                    <!-- Dashboard Link -->
                    <button @click="currentSection = 'dashboard'" 
                       class="w-full flex items-center px-4 py-2 rounded-lg transition-colors duration-200 hover:bg-gray-200 dark:hover:bg-gray-700" 
                       :class="{ 'bg-gray-200 dark:bg-gray-700': currentSection == 'dashboard', 'justify-start': sidebarOpen, 'justify-center': !sidebarOpen }"
                       title="Dashboard">
                        <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                        <span class="ml-3 truncate transition-opacity duration-200" :class="{'opacity-100': sidebarOpen, 'opacity-0': !sidebarOpen}">Dashboard</span>
                    </button>

                    <!-- Settings Link -->
                    <button @click="currentSection = 'settings'" 
                       class="w-full flex items-center px-4 py-2 rounded-lg transition-colors duration-200 hover:bg-gray-200 dark:hover:bg-gray-700" 
                       :class="{ 'bg-gray-200 dark:bg-gray-700': currentSection == 'settings', 'justify-start': sidebarOpen, 'justify-center': !sidebarOpen }"
                       title="Settings">
                        <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        <span class="ml-3 truncate transition-opacity duration-200" :class="{'opacity-100': sidebarOpen, 'opacity-0': !sidebarOpen}">Settings</span>
                    </button>

                    <!-- Security Link -->
                    <button @click="currentSection = 'security'" 
                       class="w-full flex items-center px-4 py-2 rounded-lg transition-colors duration-200 hover:bg-gray-200 dark:hover:bg-gray-700" 
                       :class="{ 'bg-gray-200 dark:bg-gray-700': currentSection == 'security', 'justify-start': sidebarOpen, 'justify-center': !sidebarOpen }"
                       title="Security">
                        <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                        <span class="ml-3 truncate transition-opacity duration-200" :class="{'opacity-100': sidebarOpen, 'opacity-0': !sidebarOpen}">Security</span>
                    </button>
                </nav>
            </aside>
            <!-- END: Sidebar -->

            <!-- Main Content Wrapper -->
            <div class="flex-1 flex flex-col transition-all duration-300"
                 :class="{'ml-64': sidebarOpen, 'ml-20': !sidebarOpen}">
                
                <!-- START: Top Navigation -->
                @include('layouts.navigation')
                <!-- END: Top Navigation -->
                
                <!-- Page Heading -->
                @if (isset($header))
                    <header class="bg-white dark:bg-gray-800 shadow flex-shrink-0">
                        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8 flex items-center">
                            <button @click="sidebarOpen = !sidebarOpen" class="text-gray-500 dark:text-gray-400 focus:outline-none mr-4">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                            </button>
                            {{ $header }}
                        </div>
                    </header>
                @endif

                <!-- Page Content -->
                <main class="flex-1 overflow-x-hidden overflow-y-auto">
                    {{ $slot }}
                </main>
            </div>
        </div>
        
        @stack('scripts')
    </body>
</html>