<x-app-layout>
    <x-slot name="header">
        <x-nav-link :href="route('profile.index')">
        {{-- <x-nav-link :href="route('profile.index')" :active="request()->routeIs('profile.index')"> --}}
            {{ __('Mis reservas') }}
        </x-nav-link>
        <x-nav-link :href="route('profile.edit')">
        {{-- <x-nav-link :href="route('profile.edit')" :active="request()->routeIs('profile.edit')"> --}}
            {{ __('Perfil') }}
        </x-nav-link>
    </x-slot>

    @section('content')

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
                <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                    <div class="max-w-xl">
                        @include('profile.partials.update-profile-information-form')
                    </div>
                </div>

                <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                    <div class="max-w-xl">
                        @include('profile.partials.update-password-form')
                    </div>
                </div>

                <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                    <div class="max-w-xl">
                        @include('profile.partials.delete-user-form')
                    </div>
                </div>
            </div>
        </div>
    @endsection

</x-app-layout>