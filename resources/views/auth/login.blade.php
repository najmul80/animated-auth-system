<x-guest-layout>
    <div class="sm:mx-auto sm:w-full sm:max-w-2xl">
        <div class="flex items-center justify-center bg-gray-900 dark:bg-transparent rounded-t-lg">
            <div class="text-center py-6 opacity-0 translate-y-4 animate-fade-in delay-100">
                <h2 class="text-3xl font-extrabold text-white">
                    Welcome Back!
                </h2>
                <p class="mt-2 text-sm text-gray-400">
                    Don't have an account? 
                    <a href="{{ route('register') }}" class="font-medium text-indigo-400 hover:text-indigo-300">
                        Sign Up
                    </a>
                </p>
            </div>
        </div>

        <div class="mt-0">
            <div class="bg-white dark:bg-gray-800 py-8 px-6 md:px-10 shadow-xl dark:shadow-2xl dark:shadow-indigo-500/10 rounded-b-lg opacity-0 translate-y-4 animate-fade-in delay-200 transition-all duration-300 ease-in-out hover:-translate-y-1 hover:shadow-2xl">
                
                <!-- Session Status -->
                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form class="space-y-6" method="POST" action="{{ route('login') }}">
                    @csrf

                    <!-- Email Address -->
                    <div class="opacity-0 translate-y-4 animate-fade-in delay-300">
                        <x-input-label for="email" value="Email Address" class="dark:text-gray-200"/>
                        <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus
                            class="w-full mt-1 dark:bg-gray-900 dark:text-gray-300 dark:border-gray-600 transition duration-300 ease-in-out focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 hover:shadow-md hover:border-indigo-400" />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <!-- Password -->
                    <div class="opacity-0 translate-y-4 animate-fade-in delay-400">
                        <x-input-label for="password" value="Password" class="dark:text-gray-200"/>
                        <x-text-input id="password" type="password" name="password" required autocomplete="current-password"
                            class="w-full mt-1 dark:bg-gray-900 dark:text-gray-300 dark:border-gray-600 transition duration-300 ease-in-out focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 hover:shadow-md hover:border-indigo-400" />
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <!-- Remember Me & Forgot Password -->
                    <div class="flex items-center justify-between opacity-0 translate-y-4 animate-fade-in delay-500">
                        <label for="remember_me" class="inline-flex items-center">
                            <input id="remember_me" type="checkbox" class="rounded dark:bg-gray-900 border-gray-300 dark:border-gray-700 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:focus:ring-indigo-600 dark:focus:ring-offset-gray-800" name="remember">
                            <span class="ms-2 text-sm text-gray-600 dark:text-gray-400">{{ __('Remember me') }}</span>
                        </label>

                        @if (Route::has('password.request'))
                            <a class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('password.request') }}">
                                {{ __('Forgot your password?') }}
                            </a>
                        @endif
                    </div>

                    <!-- Submit Button -->
                    <div class="opacity-0 translate-y-4 animate-fade-in delay-600">
                        <x-primary-button class="w-full flex justify-center py-3 px-4 text-base transition transform hover:scale-105 active:scale-95 duration-300 ease-in-out">
                            {{ __('Log In') }}
                        </x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-guest-layout>