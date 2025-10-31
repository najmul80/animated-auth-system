<x-guest-layout>
    <div class="sm:mx-auto sm:w-full sm:max-w-2xl">
        <!-- Header -->
        <div class="flex items-center justify-center bg-gray-900 dark:bg-transparent rounded-t-lg">
            <div class="text-center py-6 opacity-0 translate-y-4 animate-fade-in delay-100">
                <h2 class="text-3xl font-extrabold text-white">
                    Create a New Account
                </h2>
            </div>
        </div>

        <!-- Card -->
        <div class="mt-0">
            <div class="bg-white dark:bg-gray-800 py-8 px-6 md:px-10 shadow-xl dark:shadow-2xl dark:shadow-indigo-500/10 rounded-b-lg opacity-0 translate-y-4 animate-fade-in delay-200 transition-all duration-300 ease-in-out hover:-translate-y-1 hover:shadow-2xl">
                <form class="space-y-6" action="{{ route('register') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <!-- Profile Picture -->
                    <div class="flex flex-col items-center space-y-2 opacity-0 translate-y-4 animate-fade-in delay-300">
                        <label for="profile_image" class="cursor-pointer">
                            <img id="image-preview"
                                src="{{ asset('user-profile.jpg') }}"
                                alt="Profile Preview"
                                class="h-20 w-20 rounded-full object-cover ring-4 ring-gray-200 dark:ring-gray-600 hover:ring-indigo-300 dark:hover:ring-indigo-500 transition-all duration-300 ease-in-out transform hover:scale-110" />
                        </label>
                        <input name="profile_image" id="profile_image" type="file" class="hidden" onchange="previewImage(event)" />
                        <span class="text-sm text-gray-500 dark:text-gray-400">Tap to upload a picture (Optional)</span>
                        <x-input-error :messages="$errors->get('profile_image')" class="mt-1" />
                    </div>

                    <!-- Name -->
                    <div class="opacity-0 translate-y-4 animate-fade-in delay-400">
                        <x-input-label for="name" value="Full Name" class="dark:text-gray-200"/>
                        <x-text-input id="name" name="name" type="text" :value="old('name')" required autofocus
                            class="w-full dark:bg-gray-900 dark:text-gray-300 dark:border-gray-600 transition duration-300 ease-in-out focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 hover:shadow-md hover:border-indigo-400" />
                        <x-input-error :messages="$errors->get('name')" class="mt-1" />
                    </div>

                    <!-- Email -->
                    <div class="opacity-0 translate-y-4 animate-fade-in delay-500">
                        <x-input-label for="email" value="Email address" class="dark:text-gray-200"/>
                        <x-text-input id="email" name="email" type="email" :value="old('email')" required
                            class="w-full dark:bg-gray-900 dark:text-gray-300 dark:border-gray-600 transition duration-300 ease-in-out focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 hover:shadow-md hover:border-indigo-400" />
                        <x-input-error :messages="$errors->get('email')" class="mt-1" />
                    </div>

                    <!-- Phone -->
                    <div class="opacity-0 translate-y-4 animate-fade-in delay-600">
                        <x-input-label for="phone" value="Phone Number (Optional)" class="dark:text-gray-200"/>
                        <x-text-input id="phone" name="phone" type="text" :value="old('phone')"
                            class="w-full dark:bg-gray-900 dark:text-gray-300 dark:border-gray-600 transition duration-300 ease-in-out focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 hover:shadow-md hover:border-indigo-400" />
                        <x-input-error :messages="$errors->get('phone')" class="mt-1" />
                    </div>

                    <!-- Passwords -->
                    <div class="grid grid-cols-1 md:grid-cols-2 md:gap-6">
                        <div class="opacity-0 translate-y-4 animate-fade-in delay-700">
                            <x-input-label for="password" value="Password" class="dark:text-gray-200"/>
                            <x-text-input id="password" name="password" type="password" required autocomplete="new-password"
                                class="w-full dark:bg-gray-900 dark:text-gray-300 dark:border-gray-600 transition duration-300 ease-in-out focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 hover:shadow-md hover:border-indigo-400" />
                            <x-input-error :messages="$errors->get('password')" class="mt-1" />
                        </div>

                        <div class="mt-6 md:mt-0 opacity-0 translate-y-4 animate-fade-in delay-800">
                            <x-input-label for="password_confirmation" value="Confirm Password" class="dark:text-gray-200"/>
                            <x-text-input id="password_confirmation" name="password_confirmation" type="password" required
                                class="w-full dark:bg-gray-900 dark:text-gray-300 dark:border-gray-600 transition duration-300 ease-in-out focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 hover:shadow-md hover:border-indigo-400" />
                        </div>
                    </div>

                    <!-- Submit -->
                    <div class="opacity-0 translate-y-4 animate-fade-in delay-900">
                        <x-primary-button class="w-full flex justify-center py-3 px-4 text-base transition transform hover:scale-105 active:scale-95 duration-300 ease-in-out">
                            Create Account
                        </x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>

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
</x-guest-layout>