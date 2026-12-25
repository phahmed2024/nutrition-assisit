<!-- resources/views/profile/update-profile.blade.php -->
@php
    $role = [auth()->user()->role];
    $layout = $role == 'admin' ? 'layout.main' : 'layout.inner';

@endphp
@extends($layout)

@section('content')
    <section class="max-w-2xl mx-auto">
        <header>
            <h2 class="text-lg font-medium text-gray-900">
                Profile Information
            </h2>
            <p class="mt-1 text-sm text-gray-600">
                Update your account's profile information and email address.
            </p>
        </header>

        @if ($errors->any())
            <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('users.update', auth()->user()) }}" enctype="multipart/form-data" class="mt-6 space-y-6">
            @csrf
            @method('PATCH')

            <!-- Name -->
            <div>
                <label for="name" class="block font-medium text-sm text-gray-700">Name</label>
                <input id="name" name="name" type="text" value="{{ old('name', auth()->user()->name) }}"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required autofocus autocomplete="name">
            </div>

            <!-- Email -->
            <div>
                <label for="email" class="block font-medium text-sm text-gray-700">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email', auth()->user()->email) }}"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required autocomplete="username">
            </div>

            <!-- Mobile -->
            <div>
                <label for="mobile" class="block font-medium text-sm text-gray-700">Mobile</label>
                <input id="mobile" name="mobile" type="number" value="{{ old('mobile', auth()->user()->mobile) }}"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
            </div>

            <!-- Tel -->
            <div>
                <label for="tel" class="block font-medium text-sm text-gray-700">Telephone</label>
                <input id="tel" name="tel" type="text" value="{{ old('tel', auth()->user()->tel) }}"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
            </div>

            <!-- Professional Title -->
            <div>
                <label for="prof_tittle" class="block font-medium text-sm text-gray-700">Professional Title</label>
                <input id="prof_tittle" name="prof_tittle" type="text"
                    value="{{ old('prof_tittle', auth()->user()->prof_tittle) }}"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
            </div>

            <!-- Clinic Name -->
            <div>
                <label for="clinic_name" class="block font-medium text-sm text-gray-700">Clinic Name</label>
                <input id="clinic_name" name="clinic_name" type="text"
                    value="{{ old('clinic_name', auth()->user()->clinic_name) }}"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
            </div>

            <!-- Clinic Address -->
            <div>
                <label for="clinic_address" class="block font-medium text-sm text-gray-700">Clinic Address</label>
                <input id="clinic_address" name="clinic_address" type="text"
                    value="{{ old('clinic_address', auth()->user()->clinic_address) }}"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
            </div>

            <!-- Clinic Contact -->
            <div>
                <label for="clinic_contact" class="block font-medium text-sm text-gray-700">Clinic Contact</label>
                <input id="clinic_contact" name="clinic_contact" type="text"
                    value="{{ old('clinic_contact', auth()->user()->clinic_contact) }}"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
            </div>

            <!-- WhatsApp -->
            <div>
                <label for="whatsapp" class="block font-medium text-sm text-gray-700">WhatsApp</label>
                <input id="whatsapp" name="whatsapp" type="text"
                    value="{{ old('whatsapp', auth()->user()->whatsapp) }}"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
            </div>

            <!-- Clinic Slogan -->
            <div>
                <label for="clinic_slogan" class="block font-medium text-sm text-gray-700">Clinic Slogan</label>
                <input id="clinic_slogan" name="clinic_slogan" type="text"
                    value="{{ old('clinic_slogan', auth()->user()->clinic_slogan) }}"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
            </div>

            <!-- Clinic Logo -->
            @if (auth()->user()->clinic_logo_path)
                <img src="{{ asset('storage/' . auth()->user()->clinic_logo_path) }}" alt="Clinic Logo"
                    class="mb-2 h-20 w-20 object-cover" />
            @endif
            <div>
                <label for="clinic_logo_path" class="block font-medium text-sm text-gray-700">Clinic Logo</label>
                <input id="clinic_logo_path" name="clinic_logo_path" type="file" accept="image/*"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
            </div>

            <!-- Color Settings -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                <div class="flex flex-col items-center justify-between text-center border border-gray-300 rounded-md p-4 h-40">
                    <label for="page_bkg_clr" class="block font-medium text-sm text-gray-700">Page Background Color</label>
                    <input id="page_bkg_clr" name="page_bkg_clr" type="color"
                        value="{{ old('page_bkg_clr', auth()->user()->page_bkg_clr) }}"
                        class="mt-1 block w-16 h-10 border-gray-300 rounded-md shadow-sm">
                </div>

                <div class="flex flex-col items-center justify-between text-center border border-gray-300 rounded-md p-4 h-40">
                    <label for="text_clr" class="block font-medium text-sm text-gray-700">Text Color</label>
                    <input id="text_clr" name="text_clr" type="color"
                        value="{{ old('text_clr', auth()->user()->text_clr) }}"
                        class="mt-1 block w-16 h-10 border-gray-300 rounded-md shadow-sm">
                </div>

                <div class="flex flex-col items-center justify-between text-center border border-gray-300 rounded-md p-4 h-40">
                    <label for="card_bkg_clr" class="block font-medium text-sm text-gray-700">Card Background
                        Color</label>
                    <input id="card_bkg_clr" name="card_bkg_clr" type="color"
                        value="{{ old('card_bkg_clr', auth()->user()->card_bkg_clr) }}"
                        class="mt-1 block w-16 h-10 border-gray-300 rounded-md shadow-sm">
                </div>

                <div class="flex flex-col items-center justify-between text-center border border-gray-300 rounded-md p-4 h-40">
                    <label for="hdr_bkg_clr" class="block font-medium text-sm text-gray-700">Header Background
                        Color</label>
                    <input id="hdr_bkg_clr" name="hdr_bkg_clr" type="color"
                        value="{{ old('hdr_bkg_clr', auth()->user()->hdr_bkg_clr) }}"
                        class="mt-1 block w-16 h-10 border-gray-300 rounded-md shadow-sm">
                </div>

                <div class="flex flex-col items-center justify-between text-center border border-gray-300 rounded-md p-4 h-40">
                    <label for="hdr_text_clr" class="block font-medium text-sm text-gray-700">Header Text Color</label>
                    <input id="hdr_text_clr" name="hdr_text_clr" type="color"
                        value="{{ old('hdr_text_clr', auth()->user()->hdr_text_clr) }}"
                        class="mt-1 block w-16 h-10 border-gray-300 rounded-md shadow-sm">
                </div>

                <div class="flex flex-col items-center justify-between text-center border border-gray-300 rounded-md p-4 h-40">
                    <label for="footer_bkg_clr" class="block font-medium text-sm text-gray-700">Footer Background
                        Color</label>
                    <input id="footer_bkg_clr" name="footer_bkg_clr" type="color"
                        value="{{ old('footer_bkg_clr', auth()->user()->footer_bkg_clr) }}"
                        class="mt-1 block w-16 h-10 border-gray-300 rounded-md shadow-sm">
                </div>

                <div class="flex flex-col items-center justify-between text-center border border-gray-300 rounded-md p-4 h-40" >
                    <label for="footer_text_clr" class="block font-medium text-sm text-gray-700">Footer Text Color</label>
                    <input id="footer_text_clr" name="footer_text_clr" type="color"
                        value="{{ old('footer_text_clr', auth()->user()->footer_text_clr) }}"
                        class="mt-1 block w-16 h-10 border-gray-300 rounded-md shadow-sm">
                </div>
            </div>


            <!-- Submit -->
            <div class="flex items-center gap-4">
                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md">
                    Save
                </button>
            </div>
        </form>



    </section>
    <section class="max-w-2xl mx-auto mt-10">
        <header>
            <h2 class="text-lg font-medium text-gray-900">
                Update Password
            </h2>

            <p class="mt-1 text-sm text-gray-600">
                Ensure your account is using a long, random password to stay secure.
            </p>
        </header>

        <form method="POST" action="{{ route('password.update') }}" class="mt-6 space-y-6">
            @csrf
            @method('PUT')

            <!-- Current Password -->
            <div>
                <label for="current_password" class="block font-medium text-sm text-gray-700">
                    Current Password
                </label>
                <input id="current_password" name="current_password" type="password"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" autocomplete="current-password"
                    required>
                @error('current_password')
                    <span class="text-sm text-red-600 mt-2">{{ $message }}</span>
                @enderror
            </div>

            <!-- New Password -->
            <div>
                <label for="password" class="block font-medium text-sm text-gray-700">
                    New Password
                </label>
                <input id="password" name="password" type="password"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" autocomplete="new-password" required>
                @error('password')
                    <span class="text-sm text-red-600 mt-2">{{ $message }}</span>
                @enderror
            </div>

            <!-- Confirm Password -->
            <div>
                <label for="password_confirmation" class="block font-medium text-sm text-gray-700">
                    Confirm Password
                </label>
                <input id="password_confirmation" name="password_confirmation" type="password"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" autocomplete="new-password" required>
                @error('password_confirmation')
                    <span class="text-sm text-red-600 mt-2">{{ $message }}</span>
                @enderror
            </div>

            <div class="flex items-center gap-4">
                <button type="submit"
                    class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent
                           rounded-md font-semibold text-xs text-white uppercase tracking-widest
                           hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500
                           focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150">
                    Save
                </button>

                @if (session('status') === 'password-updated')
                    <p class="text-sm text-gray-600">Saved.</p>
                @endif
            </div>
        </form>
    </section>
    <section class="space-y-6 max-w-2xl mx-auto mt-10">
        <header>
            <h2 class="text-lg font-medium text-gray-900">
                Delete Account
            </h2>

            <p class="mt-1 text-sm text-gray-600">
                Once your account is deleted, all of its resources and data will be permanently deleted.
                Before deleting your account, please download any data or information that you wish to retain.
            </p>
        </header>

        <!-- Trigger button -->
        <button type="button"
            class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md
               font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-500
               focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150"
            x-data x-on:click="$dispatch('open-modal', 'confirm-user-deletion')">
            Delete Account
        </button>

        <!-- Modal -->
        <x-modal name="confirm-user-deletion" focusable>
            <form method="POST" action="{{ route('profile.destroy') }}" class="p-6">
                @csrf
                @method('DELETE')

                <h2 class="text-lg font-medium text-gray-900">
                    Are you sure you want to delete your account?
                </h2>

                <p class="mt-1 text-sm text-gray-600">
                    Once your account is deleted, all of its resources and data will be permanently deleted.
                    Please enter your password to confirm you would like to permanently delete your account.
                </p>

                <!-- Password input -->
                <div class="mt-6">
                    <label for="password" class="sr-only">Password</label>
                    <input id="password" name="password" type="password" placeholder="Password"
                        class="mt-1 block w-3/4 border-gray-300 rounded-md shadow-sm" required>
                    @error('password')
                        <span class="text-sm text-red-600 mt-2">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Buttons -->
                <div class="mt-6 flex justify-end">
                    <button type="button"
                        class="inline-flex items-center px-4 py-2 bg-gray-300 border border-transparent rounded-md
                               font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-400
                               focus:outline-none focus:ring-2 focus:ring-gray-400 focus:ring-offset-2 transition ease-in-out duration-150"
                        x-on:click="$dispatch('close')">
                        Cancel
                    </button>

                    <button type="submit"
                        class="ms-3 inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md
                               font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-500
                               focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150">
                        Delete Account
                    </button>
                </div>
            </form>
        </x-modal>
    </section>

@endsection
