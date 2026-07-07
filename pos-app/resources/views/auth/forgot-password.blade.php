<x-guest-layout>

    <div class="mb-8 text-center">

        <h2 class="text-3xl font-extrabold text-[#355E2B]">

            Reset Password

        </h2>

        <p class="mt-2 text-[#6B7280]">

            Enter your email address and we'll send you a password reset link.

        </p>

    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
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
                type="email"
                name="email"
                :value="old('email')"
                required
                autofocus />

            <x-input-error
                :messages="$errors->get('email')"
                class="mt-2" />

        </div>

        <div class="flex justify-end mt-6">

            <button
                type="submit"
                class="rounded-xl bg-[#7DA14B] px-8 py-3 font-semibold text-white transition duration-300 hover:bg-[#6E9240] hover:shadow-lg active:scale-95">

                Send Reset Link

            </button>

        </div>

    </form>

</x-guest-layout>