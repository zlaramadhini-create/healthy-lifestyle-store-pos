<nav x-data="{ open: false }" class="bg-white border-b border-gray-200 shadow-sm">

    <div class="max-w-screen-xl mx-auto px-6 lg:px-12">

        <div class="flex justify-between h-16">

           <!-- Logo + Search -->

            <div class="flex items-center w-full gap-8">

           <!-- Logo -->

            <a
                href="{{ route('dashboard') }}"
                class="text-2xl font-bold text-[#5C4B3B] whitespace-nowrap">

                Healthy Lifestyle Store

            </a>

           <!-- Search -->

            <div class="hidden lg:flex flex-1">

                <div class="relative w-full max-w-xl">

                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke-width="1.8"
                        stroke="currentColor"
                        class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400">

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="m21 21-4.35-4.35m0 0A7.65 7.65 0 1 0 5.35 5.35a7.65 7.65 0 0 0 11.3 11.3Z"/>

                    </svg>

                    <input
                        type="text"
                        placeholder="Search anything..."
                        class="w-full
                            pl-12
                            pr-5
                            py-3
                            rounded-2xl
                            border
                            border-gray-200
                            bg-white
                            focus:ring-[#A3B18A]
                            focus:border-[#A3B18A]">

                </div>

            </div>

            <!-- Desktop Menu -->
            <div class="hidden sm:flex items-center space-x-8 ml-auto">

                    <x-nav-link
                        :href="route('dashboard')"
                        :active="request()->routeIs('dashboard')">

                        Dashboard

                    </x-nav-link>

                    <x-nav-link
                        :href="route('categories.index')"
                        :active="request()->routeIs('categories.*')">

                        Categories

                    </x-nav-link>

                    <x-nav-link
                        :href="route('products.index')"
                        :active="request()->routeIs('products.*')">

                        Products

                    </x-nav-link>

                    <x-nav-link
                        :href="route('pos.index')"
                        :active="request()->routeIs('pos.*')">

                        POS

                    </x-nav-link>

                    <x-nav-link
                        :href="route('transactions.index')"
                        :active="request()->routeIs('transactions.*')">

                        Transactions

                    </x-nav-link>

                    <x-nav-link
                        :href="route('reports.index')"
                        :active="request()->routeIs('reports.*')">

                        Reports

                    </x-nav-link>

                </div>

            </div>

           <!-- Right Menu -->

            <div class="hidden sm:flex items-center gap-5 ml-8">

           <!-- Notification -->

            <button
                class="relative w-11 h-11 rounded-2xl bg-white border border-gray-200 hover:bg-gray-50 transition">

                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke-width="1.8"
                    stroke="currentColor"
                    class="w-6 h-6 m-auto text-gray-600">

                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022 23.848 23.848 0 0 0 5.454 1.31m5.715 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0"/>

                </svg>

                <span
                    class="absolute top-2 right-2 w-2.5 h-2.5 rounded-full bg-red-500">
                </span>

            </button>

           <!-- User -->

                <x-dropdown align="right" width="56">

                    <x-slot name="trigger">

                        <button
                            class="flex items-center gap-3 bg-white rounded-2xl px-3 py-2 border border-gray-200 hover:shadow-md transition">

                            <div
                                class="w-10 h-10 rounded-full bg-[#A3B18A] flex items-center justify-center text-white font-bold">

                                {{ strtoupper(substr(Auth::user()->name,0,1)) }}

                            </div>

                            <div class="text-left">

                                <div class="font-semibold text-[#5C4B3B]">

                                    {{ Auth::user()->name }}

                                </div>

                                <div class="text-xs text-gray-500">

                                    Cashier

                                </div>

                            </div>

                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke-width="2"
                                stroke="currentColor"
                                class="w-4 h-4 text-gray-500">

                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="m19.5 8.25-7.5 7.5-7.5-7.5"/>

                            </svg>

                        </button>

                    </x-slot>

                    <x-slot name="content">

                        <x-dropdown-link :href="route('profile.edit')">

                            Profile

                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">

                            @csrf

                            <x-dropdown-link
                                :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();">

                                Log Out

                            </x-dropdown-link>

                        </form>

                    </x-slot>

                </x-dropdown>

            </div>

            <!-- Mobile Button -->

            <div class="flex items-center sm:hidden">

                <button
                    @click="open = ! open"
                    class="p-2 rounded-md text-gray-500">

                    <svg class="h-6 w-6"
                         stroke="currentColor"
                         fill="none"
                         viewBox="0 0 24 24">

                        <path
                            :class="{'hidden': open,'inline-flex': !open}"
                            class="inline-flex"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16"/>

                        <path
                            :class="{'hidden': !open,'inline-flex': open}"
                            class="hidden"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M6 18L18 6M6 6l12 12"/>

                    </svg>

                </button>

            </div>

        </div>

    </div>

    <!-- Mobile Menu -->

    <div
        :class="{'block': open,'hidden': !open}"
        class="hidden sm:hidden border-t">

        <div class="pt-2 pb-3 space-y-1">

            <x-responsive-nav-link
                :href="route('dashboard')"
                :active="request()->routeIs('dashboard')">

                Dashboard

            </x-responsive-nav-link>

            <x-responsive-nav-link
                :href="route('categories.index')"
                :active="request()->routeIs('categories.*')">

                Categories

            </x-responsive-nav-link>

            <x-responsive-nav-link
                :href="route('products.index')"
                :active="request()->routeIs('products.*')">

                Products

            </x-responsive-nav-link>

            <x-responsive-nav-link
                :href="route('pos.index')"
                :active="request()->routeIs('pos.*')">

                POS

            </x-responsive-nav-link>

            <x-responsive-nav-link
                :href="route('transactions.index')"
                :active="request()->routeIs('transactions.*')">

                Transactions

            </x-responsive-nav-link>

            <x-responsive-nav-link
                :href="route('reports.index')"
                :active="request()->routeIs('reports.*')">

                Reports

            </x-responsive-nav-link>

        </div>

        <div class="border-t pt-4 pb-2">

            <div class="px-4">

                <div class="font-semibold">

                    {{ Auth::user()->name }}

                </div>

                <div class="text-sm text-gray-500">

                    {{ Auth::user()->email }}

                </div>

            </div>

            <div class="mt-3 space-y-1">

                <x-responsive-nav-link
                    :href="route('profile.edit')">

                    Profile

                </x-responsive-nav-link>

                <form method="POST"
                      action="{{ route('logout') }}">

                    @csrf

                    <x-responsive-nav-link
                        :href="route('logout')"
                        onclick="event.preventDefault(); this.closest('form').submit();">

                        Log Out

                    </x-responsive-nav-link>

                </form>

            </div>

        </div>

    </div>

</nav>