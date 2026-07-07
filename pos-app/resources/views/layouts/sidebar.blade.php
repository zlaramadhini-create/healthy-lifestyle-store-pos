<aside
    class="w-[235px] min-h-screen bg-white border-r border-[#ECE8DF] flex flex-col justify-between">

    <div>

        {{-- Logo --}}
        <div class="px-5 pt-7 pb-7">

            <div class="flex items-center gap-3">

                <div
                    class="w-14 h-14 rounded-2xl bg-[#7DA14B] flex items-center justify-center">

                    <img
                        src="{{ asset('images/logo.png') }}"
                        alt="Logo"
                        class="w-10 h-10">

                </div>

                <div>

                    <h2 class="text-[20px] font-bold leading-6 text-[#355E2B]">
                        Healthy
                    </h2>

                    <h2 class="text-[20px] font-bold leading-6 text-[#355E2B]">
                        Lifestyle Store
                    </h2>

                </div>

            </div>

        </div>

        {{-- Navigation --}}
        <nav class="px-4 space-y-2">

            {{-- Dashboard --}}
            <a
                href="{{ route('dashboard') }}"
                class="{{ request()->routeIs('dashboard') ? 'bg-[#7DA14B] text-white' : 'text-[#2E2E2E] hover:bg-[#F7F7F4]' }} flex items-center gap-3 rounded-2xl px-4 py-3 transition">

                <svg xmlns="http://www.w3.org/2000/svg"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke-width="1.8"
                    stroke="currentColor"
                    class="w-6 h-6">

                    <path stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M2.25 12L11.204 3.045a1.125 1.125 0 011.592 0L21.75 12M4.5 9.75V19.5A1.5 1.5 0 006 21h3.75v-5.25h4.5V21H18a1.5 1.5 0 001.5-1.5V9.75"/>

                </svg>

                <span class="font-semibold text-[16px]">
                    Dashboard
                </span>

            </a>

            {{-- Categories --}}
            <a
                href="{{ route('categories.index') }}"
                class="{{ request()->routeIs('categories.*') ? 'bg-[#7DA14B] text-white' : 'text-[#2E2E2E] hover:bg-[#F7F7F4]' }} flex items-center gap-3 rounded-xl px-4 py-3 transition">

                <svg xmlns="http://www.w3.org/2000/svg"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke-width="1.8"
                     stroke="currentColor"
                     class="w-6 h-6">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M3.75 3.75h6v6h-6v-6zm10.5 0h6v6h-6v-6zm-10.5 10.5h6v6h-6v-6zm10.5 0h6v6h-6v-6z"/>

                </svg>

                <span class="font-semibold text-[16px]">
                    Categories
                </span>

            </a>

            {{-- Products --}}
            <a
                href="{{ route('products.index') }}"
                class="{{ request()->routeIs('products.*') ? 'bg-[#7DA14B] text-white' : 'text-[#2E2E2E] hover:bg-[#F7F7F4]' }} flex items-center gap-3 rounded-xl px-4 py-3 transition">

                <svg xmlns="http://www.w3.org/2000/svg"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke-width="1.8"
                      stroke="currentColor"
                     class="w-6 h-6">

                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M5.25 7.5h13.5l-.75 12a1.5 1.5 0 01-1.497 1.406H7.497A1.5 1.5 0 016 19.5l-.75-12zM9 7.5V6a3 3 0 016 0v1.5"/>

                </svg>

                <span class="font-semibold text-[16px]">
                    Products
                </span>

            </a>

            {{-- POS --}}
            <a
                href="{{ route('pos.index') }}"
                class="{{ request()->routeIs('pos.*') ? 'bg-[#7DA14B] text-white' : 'text-[#2E2E2E] hover:bg-[#F7F7F4]' }} flex items-center gap-3 rounded-xl px-4 py-3 transition">

                <svg xmlns="http://www.w3.org/2000/svg"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke-width="1.8"
                     stroke="currentColor"
                     class="w-6 h-6">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M2.25 3h1.386a.75.75 0 01.728.572L5.1 6.75m0 0h13.65l-1.5 7.5H6.75L5.1 6.75zm1.65 11.25a1.125 1.125 0 100 2.25 1.125 1.125 0 000-2.25zm9.75 0a1.125 1.125 0 100 2.25 1.125 1.125 0 000-2.25z"/>

                </svg>

                <span class="font-semibold text-[16px]">
                    POS
                </span>

            </a>

            {{-- Transactions --}}
            <a
                href="{{ route('transactions.index') }}"
                class="{{ request()->routeIs('transactions.*') ? 'bg-[#7DA14B] text-white' : 'text-[#2E2E2E] hover:bg-[#F7F7F4]' }} flex items-center gap-3 rounded-xl px-4 py-3 transition">

                <svg xmlns="http://www.w3.org/2000/svg"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke-width="1.8"
                    stroke="currentColor"
                    class="w-6 h-6">

                    <path stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M7.5 3.75h7.5l3 3v13.5H7.5a1.5 1.5 0 01-1.5-1.5V5.25a1.5 1.5 0 011.5-1.5zm3 6h4.5m-4.5 3h4.5m-4.5 3h3"/>

                </svg>

                <span class="font-semibold text-[16px]">
                    Transactions
                </span>

            </a>

            {{-- Reports --}}
            <a
                href="{{ route('reports.index') }}"
                class="{{ request()->routeIs('reports.*') ? 'bg-[#7DA14B] text-white' : 'text-[#2E2E2E] hover:bg-[#F7F7F4]' }} flex items-center gap-3 rounded-xl px-4 py-3 transition">

                <svg xmlns="http://www.w3.org/2000/svg"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke-width="1.8"
                    stroke="currentColor"
                    class="w-6 h-6">

                    <path stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M3.75 19.5h16.5M7.5 16.5V9m4.5 7.5V4.5m4.5 12V12"/>

                </svg>

                <span class="font-semibold text-[16px]">
                    Reports
                </span>

            </a>

        </nav>

    </div>

    {{-- Footer --}}
    <div class="p-4">

        <div class="rounded-[26px] bg-[#F7F4EE] p-6">

            <img
                src="{{ asset('images/dashboard/dashboard-hero.png') }}"
                class="w-28 mx-auto mb-4"
                alt="Healthy Lifestyle">

            <h3 class="text-lg font-bold text-[#355E2B]">
                Healthy choices
            </h3>

            <p class="text-[#355E2B]">
                for a better life
            </p>

            <p class="text-sm text-gray-500 mt-3 leading-6">
                Healthy food, healthy body, healthy mind.
            </p>

        </div>

    </div>

</aside>