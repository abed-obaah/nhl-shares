<x-guest-layout>
    <div class="w-full">
        <!-- Header -->
        <div class="text-center mb-8">
            <h2 class="text-3xl font-bold text-white">
                Welcome Back
            </h2>
            <p class="mt-2 text-gray-300">
                Sign in to your NHL IceShares account
            </p>
        </div>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}" class="space-y-6">
            @csrf

            <!-- Email Address -->
            <div>
                <x-input-label for="email" :value="__('Email')" class="text-white text-sm font-medium" />
                <x-text-input 
                    id="email" 
                    class="block mt-2 w-full bg-white/5 border-gray-600 text-white placeholder-gray-400 focus:border-[#FCA311] focus:ring-[#FCA311] rounded-xl" 
                    type="email" 
                    name="email" 
                    :value="old('email')" 
                    required 
                    autofocus 
                    autocomplete="username"
                    placeholder="Enter your email"
                />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <!-- Password -->
            <div>
                <x-input-label for="password" :value="__('Password')" class="text-white text-sm font-medium" />
                <x-text-input 
                    id="password" 
                    class="block mt-2 w-full bg-white/5 border-gray-600 text-white placeholder-gray-400 focus:border-[#FCA311] focus:ring-[#FCA311] rounded-xl"
                    type="password"
                    name="password"
                    required 
                    autocomplete="current-password"
                    placeholder="Enter your password"
                />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <!-- Remember Me & Forgot Password -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <label for="remember_me" class="inline-flex items-center">
                    <input 
                        id="remember_me" 
                        type="checkbox" 
                        class="rounded bg-white/5 border-gray-600 text-[#FCA311] focus:ring-[#FCA311]" 
                        name="remember"
                    >
                    <span class="ms-2 text-sm text-gray-300">{{ __('Remember me') }}</span>
                </label>

                @if (Route::has('password.request'))
                    <a class="text-sm text-[#FCA311] hover:text-[#e59400] transition-colors duration-200 text-center sm:text-right" href="{{ route('password.request') }}">
                        {{ __('Forgot your password?') }}
                    </a>
                @endif
            </div>

            <!-- Login Button -->
            <button type="submit" class="w-full text-base bg-[#FCA311] hover:bg-[#e59400] text-white py-3 rounded-full transition-colors duration-200 font-semibold">
                {{ __('Sign In') }}
            </button>

            <!-- Register Link -->
            <div class="text-center mt-6">
                <p class="text-sm text-gray-300">
                    Don't have an account?
                    <a href="{{ route('register') }}" class="font-semibold text-[#FCA311] hover:text-[#e59400] transition-colors duration-200 ml-1">
                        Create one now
                    </a>
                </p>
            </div>
        </form>
    </div>
</x-guest-layout>