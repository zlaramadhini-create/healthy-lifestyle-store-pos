@extends('layouts.app')

@section('content')

<div class="space-y-5">

    {{-- HERO --}}
    <section
        class="bg-white
               border border-[#ECE8DF]
               rounded-[26px]
               shadow-sm
               px-8 py-5">

        <div class="flex items-center justify-between">

            <div>

                <span
                    class="inline-flex
                           items-center
                           rounded-full
                           bg-[#EEF5E6]
                           px-4
                           py-2
                           text-[11px]
                           font-bold
                           uppercase
                           tracking-[2px]
                           text-[#76953B]">

                    Account Management

                </span>

                <h1
                    class="mt-2
                           text-[42px]
                           font-black
                           text-[#202020]">

                    Profile

                </h1>

                <p
                    class="mt-2
                           max-w-lg
                           text-[15px]
                           leading-7
                           text-gray-500">

                    Manage your account information,
                    password, and account settings.

                </p>

            </div>

        </div>

    </section>



    {{-- PROFILE INFORMATION --}}
    <section
        class="bg-white
               border border-[#ECE8DF]
               rounded-[24px]
               shadow-sm
               p-8">

        <div class="max-w-3xl">

            @include('profile.partials.update-profile-information-form')

        </div>

    </section>



    {{-- UPDATE PASSWORD --}}
    <section
        class="bg-white
               border border-[#ECE8DF]
               rounded-[24px]
               shadow-sm
               p-8">

        <div class="max-w-3xl">

            @include('profile.partials.update-password-form')

        </div>

    </section>



    {{-- DELETE ACCOUNT --}}
    <section
        class="bg-white
               border border-red-200
               rounded-[24px]
               shadow-sm
               p-8">

        <div class="max-w-3xl">

            @include('profile.partials.delete-user-form')

        </div>

    </section>

</div>

@endsection