<x-guest-layout>
    
    <div class="mb-8 text-center">

        <h2 class="text-3xl font-extrabold text-[#355E2B]">

             Log In

        </h2>

        <p class="mt-2 text-[#6B7280]">

            Log in to manage products, sales, and inventory.

        </p>

    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label
                for="email"
                class="font-semibold text-[#355E2B]"
                :value="__('Email Address')" />

            <x-text-input
                id="email"
                class="block mt-2 w-full rounded-xl border-[#D8D8D8] px-4 py-3 focus:border-[#7DA14B] focus:ring-2 focus:ring-[#CFE5B0]"
                type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                        
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label
                for="password"
                class="font-semibold text-[#355E2B]"
                :value="__('Password')" />

            <x-text-input id="password"
                          class="block mt-2 w-full rounded-xl border-[#D8D8D8] px-4 py-3 focus:border-[#7DA14B] focus:ring-2 focus:ring-[#CFE5B0]"
                          type="password"
                          name="password"
                          required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input
                    id="remember_me"
                    type="checkbox"
                    class="h-4 w-4 rounded border-gray-300 text-[#7DA14B] focus:ring-[#7DA14B]"
                    name="remember">
                <span class="ms-2 text-sm font-medium text-[#355E2B]">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-between mt-6">
            @if (Route::has('password.request'))
                <a
                    class="text-sm font-semibold text-[#7DA14B] transition duration-200 hover:text-[#6E9240] hover:underline"
                    href="{{ route('password.request') }}">

                    Forgot Password?

                </a>
            @endif

            <button
                type="submit"
                class="ms-3 rounded-xl bg-[#7DA14B] px-8 py-3 font-semibold text-white transition duration-300 hover:bg-[#6E9240] hover:shadow-lg active:scale-95">

                Log In

            </button>
        </div>
    </form>
</x-guest-layout>