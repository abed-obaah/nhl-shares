<x-guest-layout>
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Name')" class="text-white text-sm font-medium"/>
            <x-text-input id="name"   class="block mt-2 w-full bg-white/5 border-gray-600 text-white placeholder-gray-400 focus:border-[#FCA311] focus:ring-[#FCA311] rounded-xl" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')"  class="text-white text-sm font-medium"/>
            <x-text-input id="email"   class="block mt-2 w-full bg-white/5 border-gray-600 text-white placeholder-gray-400 focus:border-[#FCA311] focus:ring-[#FCA311] rounded-xl" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" class="text-white text-sm font-medium"/>

            <x-text-input id="password"   class="block mt-2 w-full bg-white/5 border-gray-600 text-white placeholder-gray-400 focus:border-[#FCA311] focus:ring-[#FCA311] rounded-xl"
                            type="password"
                            name="password"
                            required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" class="text-white text-sm font-medium"/>

            <x-text-input id="password_confirmation"   class="block mt-2 w-full bg-white/5 border-gray-600 text-white placeholder-gray-400 focus:border-[#FCA311] focus:ring-[#FCA311] rounded-xl"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 hover:text-[#FCA311] rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

           <button class="w-full text-base bg-[#FCA311] hover:bg-[#e59400] text-white py-3 rounded-full transition-colors duration-200 font-semibold">
                {{ __('Register') }}
            </button>
        </div>
    </form>
</x-guest-layout>
