<header class="bg-white border-b border-[#ECE8DF] h-24 px-10 flex items-center justify-between">

    {{-- LEFT --}}

    <div class="flex items-center">

        {{-- Search --}}

        <div class="relative ml-2">

            <svg
                xmlns="http://www.w3.org/2000/svg"
                fill="none"
                viewBox="0 0 24 24"
                stroke-width="1.8"
                stroke="currentColor"
                class="absolute left-5 top-1/2 -translate-y-1/2 w-6 h-6 text-gray-400">

                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="M21 21l-4.35-4.35m1.6-5.15a7 7 0 11-14 0 7 7 0 0114 0z"/>

            </svg>

            <input
                type="text"
                placeholder="Search anything..."
                class="w-[540px]
                       h-14
                       rounded-2xl
                       border
                       border-[#E6E1D8]
                       bg-white
                       pl-14
                       pr-6
                       text-[17px]
                       focus:outline-none
                       focus:ring-2
                       focus:ring-[#76953B]">

        </div>

    </div>

    {{-- RIGHT --}}

    <div class="flex items-center gap-6">


        {{-- Profile --}}
        <div
            x-data="{ open: false }"
            class="relative">

            <button
                @click="open = !open"
                class="flex items-center gap-4 rounded-2xl px-2 py-2 hover:bg-[#F8F6F2] transition focus:outline-none cursor-pointer">

                <div
                    class="w-14 h-14 rounded-full bg-[#76953B] text-white text-xl font-bold flex items-center justify-center">

                    {{ strtoupper(substr(Auth::user()->name,0,1)) }}

                </div>

                <div class="text-left">

                    <h3 class="text-[17px] font-bold text-[#2D2D2D]">

                        {{ Auth::user()->name }}

                    </h3>

                    <p class="text-sm text-gray-500">

                        Admin

                    </p>

                </div>

                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke-width="2"
                    stroke="currentColor"
                    class="w-5 h-5 text-gray-500 transition duration-200"
                    :class="{ 'rotate-180': open }">

                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M19.5 8.25L12 15.75 4.5 8.25"/>

                </svg>

            </button>


            {{-- Dropdown --}}
            <div
                x-show="open"
                @click.outside="open = false"
                x-transition
                style="display:none"
                class="absolute right-0 mt-3 w-52 rounded-2xl bg-white border border-[#ECE8DF] shadow-xl overflow-hidden z-50">

                <a
                    href="{{ route('profile.edit') }}"
                    class="block px-5 py-3 border-b border-[#ECE8DF] hover:bg-[#F8F6F2] transition">

                    Profile

                </a>

                <form
                    method="POST"
                    action="{{ route('logout') }}">

                    @csrf

                    <button
                        type="submit"
                        class="w-full text-left px-5 py-3 hover:bg-[#F8F6F2] transition">

                        Logout

                    </button>

                </form>

            </div>

        </div>

    </div>

</header>