<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            <!-- The header title is dynamically controlled by Alpine.js from the parent layout -->
            <span x-text="
                currentSection == 'settings' ? 'Account Settings' :
                (currentSection == 'security' ? 'Security Settings' : 'Dashboard')
            "></span>
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- START: Dynamic Content Sections with Smooth Transitions -->
            
            <!-- Section 1: Dashboard -->
            <div x-show="currentSection == 'dashboard'" 
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 transform scale-95"
                 x-transition:enter-end="opacity-100 transform scale-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 transform scale-100"
                 x-transition:leave-end="opacity-0 transform scale-95"
                 class="space-y-6">
                
                <!-- Welcome Banner -->
                <div class="bg-indigo-600 dark:bg-indigo-800 rounded-lg shadow-lg p-6 md:p-8 text-white">
                    <div class="flex items-center space-x-6">
                        <img class="h-20 w-20 rounded-full object-cover ring-4 ring-indigo-400 dark:ring-indigo-600" src="{{ Auth::user()->profile_image ? asset('storage/' . Auth::user()->profile_image) : asset('user-profile.jpg') }}" alt="{{ Auth::user()->name }}">
                        <div>
                            <h2 class="text-3xl font-bold">Welcome back, {{ Auth::user()->name }}!</h2>
                            <p class="mt-1 text-indigo-200">Here's a quick overview of your account status.</p>
                        </div>
                    </div>
                </div>

                <!-- Stats Cards -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Profile Status</h3>
                        <p class="text-gray-600 dark:text-gray-400 mt-2">
                            Your profile is <span class="font-bold text-green-500">Active</span> and up-to-date.
                        </p>
                    </div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Email Verification</h3>
                        <p class="text-gray-600 dark:text-gray-400 mt-2">
                            @if(Auth::user()->hasVerifiedEmail())
                                <span class="font-bold text-green-500">Verified</span> on {{ Auth::user()->email_verified_at->toFormattedDateString() }}
                            @else
                                <span class="font-bold text-yellow-500">Not Verified</span>
                            @endif
                        </p>
                    </div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Member Since</h3>
                        <p class="text-gray-600 dark:text-gray-400 mt-2">
                            {{ Auth::user()->created_at->diffForHumans() }}
                        </p>
                    </div>
                </div>

                <!-- Profile Summary Card -->
                <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md">
                    <div class="flex justify-between items-center">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Your Information</h3>
                        <button @click="currentSection = 'settings'" class="text-sm font-medium text-indigo-600 dark:text-indigo-400 hover:underline">Edit Profile</button>
                    </div>
                    <div class="mt-4 border-t dark:border-gray-700 pt-4 space-y-3">
                        <p><strong>Name:</strong> {{ Auth::user()->name }}</p>
                        <p><strong>Email:</strong> {{ Auth::user()->email }}</p>
                        <p><strong>Phone:</strong> {{ Auth::user()->phone ?? 'Not Provided' }}</p>
                    </div>
                </div>
            </div>

            <!-- Section 2: Settings (Profile Information) -->
            <div x-show="currentSection == 'settings'"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 transform scale-95"
                 x-transition:enter-end="opacity-100 transform scale-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 transform scale-100"
                 x-transition:leave-end="opacity-0 transform scale-95"
                 style="display: none;"> <!-- This prevents a flash of content on page load -->
                <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                    <div class="max-w-xl mx-auto">
                        @include('profile.partials.update-profile-information-form')
                    </div>
                </div>
            </div>

            <!-- Section 3: Security -->
            <div x-show="currentSection == 'security'"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 transform scale-95"
                 x-transition:enter-end="opacity-100 transform scale-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 transform scale-100"
                 x-transition:leave-end="opacity-0 transform scale-95"
                 class="space-y-6" style="display: none;"> <!-- This prevents a flash of content on page load -->
                <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                    <div class="max-w-xl mx-auto">
                        @include('profile.partials.update-password-form')
                    </div>
                </div>
                <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                    <div class="max-w-xl mx-auto">
                        @include('profile.partials.delete-user-form')
                    </div>
                </div>
            </div>
            <!-- END: Dynamic Content Sections -->
            
        </div>
    </div>

    @push('scripts')
        <script>
            function previewImage(event) {
                const reader = new FileReader();
                reader.onload = function() {
                    document.getElementById('image-preview').src = reader.result;
                };
                if (event.target.files[0]) {
                    reader.readAsDataURL(event.target.files[0]);
                }
            }
        </script>
    @endpush
</x-app-layout>