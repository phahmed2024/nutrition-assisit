@php
    $role = auth()->user()->role;
    $layout = $role === 'admin' ? 'layout.main' : 'layout.inner';
@endphp

@extends($layout)

@section('title', 'Profile')

@section('content')

    <div class="py-8 sm:py-12">
        <div class="w-full max-w-7xl mx-auto space-y-6 px-4 sm:px-6 lg:px-8">

            {{-- ========================================= --}}
            {{-- PROFILE INFORMATION --}}
            {{-- ========================================= --}}

            <div class="bg-white dark:bg-gray-800 p-4 shadow sm:rounded-lg sm:p-8">

                <div class="max-w-xl">

                    <h2 class="text-lg font-medium text-gray-900 dark:text-white">
                        Profile Information
                    </h2>

                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                        Update your account's profile information and email address.
                    </p>


                    {{-- General validation errors --}}
                    @if ($errors->any())
                        <div class="flash-message mt-4 rounded-md bg-red-50 p-4 text-sm text-red-700">
                            <ul class="list-disc pl-5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif


                    {{-- Profile updated --}}
                    @if (session('status') === 'profile-updated')
                        <div class="flash-message mt-4 rounded-md bg-green-50 p-4 text-sm text-green-700">
                            Profile updated successfully.
                        </div>
                    @endif


                    {{-- ========================================= --}}
                    {{-- PROFILE FORM --}}
                    {{-- ========================================= --}}

                    <form method="POST"
                          action="{{ route('profile.update') }}"
                          enctype="multipart/form-data"
                          class="mt-6 space-y-6">

                        @csrf
                        @method('PATCH')


                        {{-- Name --}}
                        <div>
                            <label for="name"
                                   class="block text-sm font-medium text-gray-700 dark:text-gray-200">
                                Name
                            </label>

                            <input
                                id="name"
                                name="name"
                                type="text"
                                value="{{ old('name', $user->name) }}"
                                required
                                autofocus
                                autocomplete="name"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm
                                       focus:border-green-500 focus:ring-green-500
                                       dark:bg-gray-700 dark:border-gray-600 dark:text-white">

                            @error('name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>


                        {{-- Email --}}
                        <div>
                            <label for="email"
                                   class="block text-sm font-medium text-gray-700 dark:text-gray-200">
                                Email
                            </label>

                            <input
                                id="email"
                                name="email"
                                type="email"
                                value="{{ old('email', $user->email) }}"
                                required
                                autocomplete="username"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm
                                       focus:border-green-500 focus:ring-green-500
                                       dark:bg-gray-700 dark:border-gray-600 dark:text-white">

                            @error('email')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>


                        {{-- Email verification --}}
                        @if ($mustVerifyEmail && $user->email_verified_at === null)

                            <div>

                                <p class="text-sm text-gray-800 dark:text-gray-200">
                                    Your email address is unverified.
                                </p>

                                <form method="POST"
                                      action="{{ route('verification.send') }}"
                                      class="mt-2">

                                    @csrf

                                    <button
                                        type="submit"
                                        class="text-sm text-green-600 underline hover:text-green-800">
                                        Click here to re-send the verification email.
                                    </button>

                                </form>

                                @if (session('status') === 'verification-link-sent')
                                    <p class="flash-message mt-2 text-sm font-medium text-green-600">
                                        A new verification link has been sent to your email address.
                                    </p>
                                @endif

                            </div>

                        @endif


                        {{-- Mobile --}}
                        <div>
                            <label for="mobile"
                                   class="block text-sm font-medium text-gray-700 dark:text-gray-200">
                                Mobile
                            </label>

                            <input
                                id="mobile"
                                name="mobile"
                                type="text"
                                value="{{ old('mobile', $user->mobile) }}"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm
                                       focus:border-green-500 focus:ring-green-500
                                       dark:bg-gray-700 dark:border-gray-600 dark:text-white">

                            @error('mobile')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>


                        {{-- Telephone --}}
                        <div>
                            <label for="tel"
                                   class="block text-sm font-medium text-gray-700 dark:text-gray-200">
                                Telephone
                            </label>

                            <input
                                id="tel"
                                name="tel"
                                type="text"
                                value="{{ old('tel', $user->tel) }}"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm
                                       focus:border-green-500 focus:ring-green-500
                                       dark:bg-gray-700 dark:border-gray-600 dark:text-white">

                            @error('tel')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>


                        {{-- Professional Title --}}
                        <div>
                            <label for="prof_tittle"
                                   class="block text-sm font-medium text-gray-700 dark:text-gray-200">
                                Professional Title
                            </label>

                            <input
                                id="prof_tittle"
                                name="prof_tittle"
                                type="text"
                                value="{{ old('prof_tittle', $user->prof_tittle) }}"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm
                                       focus:border-green-500 focus:ring-green-500
                                       dark:bg-gray-700 dark:border-gray-600 dark:text-white">

                            @error('prof_tittle')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>


                        {{-- Clinic Name --}}
                        <div>
                            <label for="clinic_name"
                                   class="block text-sm font-medium text-gray-700 dark:text-gray-200">
                                Clinic Name
                            </label>

                            <input
                                id="clinic_name"
                                name="clinic_name"
                                type="text"
                                value="{{ old('clinic_name', $user->clinic_name) }}"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm
                                       focus:border-green-500 focus:ring-green-500
                                       dark:bg-gray-700 dark:border-gray-600 dark:text-white">

                            @error('clinic_name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>


                        {{-- Clinic Address --}}
                        <div>
                            <label for="clinic_address"
                                   class="block text-sm font-medium text-gray-700 dark:text-gray-200">
                                Clinic Address
                            </label>

                            <input
                                id="clinic_address"
                                name="clinic_address"
                                type="text"
                                value="{{ old('clinic_address', $user->clinic_address) }}"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm
                                       focus:border-green-500 focus:ring-green-500
                                       dark:bg-gray-700 dark:border-gray-600 dark:text-white">

                            @error('clinic_address')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>


                        {{-- Clinic Contact --}}
                        <div>
                            <label for="clinic_contact"
                                   class="block text-sm font-medium text-gray-700 dark:text-gray-200">
                                Clinic Contact
                            </label>

                            <input
                                id="clinic_contact"
                                name="clinic_contact"
                                type="text"
                                value="{{ old('clinic_contact', $user->clinic_contact) }}"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm
                                       focus:border-green-500 focus:ring-green-500
                                       dark:bg-gray-700 dark:border-gray-600 dark:text-white">

                            @error('clinic_contact')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>


                        {{-- WhatsApp --}}
                        <div>
                            <label for="whatsapp"
                                   class="block text-sm font-medium text-gray-700 dark:text-gray-200">
                                WhatsApp
                            </label>

                            <input
                                id="whatsapp"
                                name="whatsapp"
                                type="text"
                                value="{{ old('whatsapp', $user->whatsapp) }}"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm
                                       focus:border-green-500 focus:ring-green-500
                                       dark:bg-gray-700 dark:border-gray-600 dark:text-white">

                            @error('whatsapp')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>


                        {{-- Clinic Slogan --}}
                        <div>
                            <label for="clinic_slogan"
                                   class="block text-sm font-medium text-gray-700 dark:text-gray-200">
                                Clinic Slogan
                            </label>

                            <input
                                id="clinic_slogan"
                                name="clinic_slogan"
                                type="text"
                                value="{{ old('clinic_slogan', $user->clinic_slogan) }}"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm
                                       focus:border-green-500 focus:ring-green-500
                                       dark:bg-gray-700 dark:border-gray-600 dark:text-white">

                            @error('clinic_slogan')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>


                        {{-- Clinic Logo --}}
                        <div>

                            <label for="clinic_logo_path"
                                   class="block text-sm font-medium text-gray-700 dark:text-gray-200">
                                Clinic Logo
                            </label>


                            {{-- Existing logo --}}
                            @if ($user->clinic_logo_path)

                                <div class="mt-2">
                                    <img
                                        src="{{ asset('storage/' . $user->clinic_logo_path) }}"
                                        alt="Clinic Logo"
                                        class="h-24 w-24 rounded-md object-cover border">
                                </div>

                            @endif


                            <input
                                id="clinic_logo_path"
                                name="clinic_logo_path"
                                type="file"
                                accept="image/jpeg,image/png,image/jpg,image/gif"
                                class="mt-2 block w-full rounded-md border border-gray-300
                                       bg-white px-3 py-2 text-sm
                                       dark:bg-gray-700 dark:border-gray-600 dark:text-white">

                            <p class="mt-1 text-xs text-gray-500">
                                JPG, PNG or GIF. Maximum size: 2MB.
                            </p>

                            @error('clinic_logo_path')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror

                        </div>


                        {{-- ========================================= --}}
                        {{-- COLOR PICKERS --}}
                        {{-- ========================================= --}}

                        <div class="grid grid-cols-2 gap-4 sm:grid-cols-4">

                            @php
                                $colors = [
                                    [
                                        'id' => 'page_bkg_clr',
                                        'label' => 'Page Background Color',
                                    ],
                                    [
                                        'id' => 'text_clr',
                                        'label' => 'Text Color',
                                    ],
                                    [
                                        'id' => 'card_bkg_clr',
                                        'label' => 'Card Background Color',
                                    ],
                                    [
                                        'id' => 'hdr_bkg_clr',
                                        'label' => 'Header Background Color',
                                    ],
                                    [
                                        'id' => 'hdr_text_clr',
                                        'label' => 'Header Text Color',
                                    ],
                                    [
                                        'id' => 'footer_bkg_clr',
                                        'label' => 'Footer Background Color',
                                    ],
                                    [
                                        'id' => 'footer_text_clr',
                                        'label' => 'Footer Text Color',
                                    ],
                                ];
                            @endphp


                            @foreach ($colors as $field)

                                <div
                                    class="flex h-40 flex-col items-center justify-between rounded-md
                                           border border-gray-300 p-4 text-center">

                                    <label
                                        for="{{ $field['id'] }}"
                                        class="text-sm font-medium text-gray-700 dark:text-gray-200">
                                        {{ $field['label'] }}
                                    </label>


                                    <input
                                        type="color"
                                        id="{{ $field['id'] }}"
                                        name="{{ $field['id'] }}"
                                        value="{{ old($field['id'], $user->{$field['id']} ?? '#ffffff') }}"
                                        class="mt-2 h-10 w-16 cursor-pointer">


                                    @error($field['id'])
                                        <p class="mt-2 text-xs text-red-600">
                                            {{ $message }}
                                        </p>
                                    @enderror

                                </div>

                            @endforeach

                        </div>


                        {{-- Save --}}
                        <div class="flex items-center gap-4">

                            <button
                                type="submit"
                                class="rounded-md bg-green-600 px-4 py-2
                                       text-sm font-medium text-white
                                       hover:bg-green-700
                                       focus:outline-none focus:ring-2
                                       focus:ring-green-500">
                                update
                            </button>

                            @if (session('status') === 'profile-updated')
                                <p class="flash-message text-sm text-gray-600 dark:text-gray-400">
                                    Saved.
                                </p>
                            @endif

                        </div>

                    </form>

                </div>
            </div>


            {{-- ========================================= --}}
            {{-- UPDATE PASSWORD --}}
            {{-- ========================================= --}}

            <div class="bg-white dark:bg-gray-800 p-4 shadow sm:rounded-lg sm:p-8">

                <div class="max-w-xl">

                    <h2 class="text-lg font-medium text-gray-900 dark:text-white">
                        Update Password
                    </h2>

                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                        Ensure your account is using a long, random password to stay secure.
                    </p>


                    @if (session('status') === 'password-updated')
                        <div class="flash-message mt-4 rounded-md bg-green-50 p-4 text-sm text-green-700">
                            Password updated successfully.
                        </div>
                    @endif


                    <form method="POST"
                          action="{{ route('password.update') }}"
                          class="mt-6 space-y-6">

                        @csrf
                        @method('PUT')


                        {{-- Current Password --}}
                        <div>

                            <label
                                for="current_password"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-200">
                                Current Password
                            </label>

                            <input
                                id="current_password"
                                name="current_password"
                                type="password"
                                autocomplete="current-password"
                                required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm
                                       focus:border-green-500 focus:ring-green-500
                                       dark:bg-gray-700 dark:border-gray-600 dark:text-white">

                            @error('current_password')
                                <p class="mt-1 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>


                        {{-- New Password --}}
                        <div>

                            <label
                                for="password"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-200">
                                New Password
                            </label>

                            <input
                                id="password"
                                name="password"
                                type="password"
                                autocomplete="new-password"
                                required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm
                                       focus:border-green-500 focus:ring-green-500
                                       dark:bg-gray-700 dark:border-gray-600 dark:text-white">

                            @error('password')
                                <p class="mt-1 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>


                        {{-- Confirm Password --}}
                        <div>

                            <label
                                for="password_confirmation"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-200">
                                Confirm Password
                            </label>

                            <input
                                id="password_confirmation"
                                name="password_confirmation"
                                type="password"
                                autocomplete="new-password"
                                required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm
                                       focus:border-green-500 focus:ring-green-500
                                       dark:bg-gray-700 dark:border-gray-600 dark:text-white">

                            @error('password_confirmation')
                                <p class="mt-1 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>


                        <button
                            type="submit"
                            class="rounded-md bg-green-600 px-4 py-2
                                   text-sm font-medium text-white
                                   hover:bg-green-700">
                            Update
                        </button>

                    </form>

                </div>
            </div>


            {{-- ========================================= --}}
            {{-- DELETE ACCOUNT --}}
            {{-- ========================================= --}}

            <div class="bg-white dark:bg-gray-800 p-4 shadow sm:rounded-lg sm:p-8">

                <div class="max-w-xl">

                    <h2 class="text-lg font-medium text-gray-900 dark:text-white">
                        Delete Account
                    </h2>

                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                        Once your account is deleted, all of its resources and data will
                        be permanently deleted.
                    </p>


                    <form
                        method="POST"
                        action="{{ route('profile.destroy') }}"
                        class="mt-6"
                        onsubmit="return confirm('Are you sure you want to delete your account?');">

                        @csrf
                        @method('DELETE')

                        <button
                            type="submit"
                            class="rounded-md bg-red-600 px-4 py-2
                                   text-sm font-medium text-white
                                   hover:bg-red-700
                                   focus:outline-none focus:ring-2
                                   focus:ring-red-500">
                            Delete Account
                        </button>

                    </form>

                </div>
            </div>

        </div>
    </div>


    {{-- ========================================= --}}
    {{-- FLASH MESSAGE TIMEOUT --}}
    {{-- ========================================= --}}

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            document.querySelectorAll('.flash-message').forEach(function (message) {

                setTimeout(function () {

                    message.style.transition = 'opacity 0.5s ease';
                    message.style.opacity = '0';

                    setTimeout(function () {
                        message.remove();
                    }, 500);

                }, 3000);

            });

        });
    </script>

@endsection
