@component('layouts.admin')

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="mb-6">
            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center px-3 py-2 bg-white border border-gray-200 rounded-lg shadow-sm hover:bg-gray-50">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                {{ __('Kembali ke Dashboard') }}
            </a>
        </div>
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Admin Profile Header -->
            <div class="p-4 sm:p-8 bg-white shadow-lg rounded-2xl">
                <div class="max-w-xl">
                    <header class="mb-6">
                        <h2 class="text-2xl font-bold text-gray-900 flex items-center">
                            <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center mr-3">
                                <svg class="w-5 h-5 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            {{ __('Admin Profile') }}
                        </h2>
                        <p class="mt-1 text-sm text-gray-600">
                            {{ __('Update admin account information.') }}
                        </p>
                    </header>

                    {{-- Include the livewire profile forms (they handle auth user automatically) --}}
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <!-- Update Password (reuse existing partial) -->
            <div class="p-4 sm:p-8 bg-white shadow-lg rounded-2xl">
                <div class="max-w-xl">
                    <header class="mb-6">
                        <h2 class="text-2xl font-bold text-gray-900 flex items-center">
                            <div class="w-10 h-10 bg-yellow-100 rounded-xl flex items-center justify-center mr-3">
                                <svg class="w-5 h-5 text-yellow-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            {{ __('Perbarui Password') }}
                        </h2>
                        <p class="mt-1 text-sm text-gray-600">
                            {{ __('Ensure your admin account uses a strong password.') }}
                        </p>
                    </header>

                    @include('profile.partials.update-password-form')
                </div>
            </div>

        </div>
    </div>

@endcomponent
