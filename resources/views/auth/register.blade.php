@extends('layout.basic')

@section('content')

<div class="min-h-screen bg-gray-50 py-8 px-4">
    <div class="mx-auto w-full max-w-5xl">

```
    {{-- Header --}}
    <div class="mb-6 text-center">
        <div class="mx-auto mb-4 flex h-20 w-24 sm:w-36 items-center justify-center rounded-full bg-green-100">
            {{-- <svg class="h-7 w-7 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM4 20a8 8 0 0116 0"/>
            </svg> --}}
             <img src="{{ asset('images/nutrition_logo.jpg') }}"
                    alt="Nutrition Assist Logo">
        </div>

        <h1 class="text-2xl font-bold text-gray-800">
            Create Your Account
        </h1>

        <p class="mt-1 text-sm text-gray-600">
            Register your nutrition clinic account
        </p>
    </div>

    {{-- Register Card --}}
    <div class="rounded-xl bg-white p-6 shadow-sm sm:p-8">

        @if (session('status'))
            <div class="mb-6 rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-700">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 rounded-lg border border-red-200 bg-red-50 p-4">
                <p class="font-medium text-red-700">
                    Please correct the following errors:
                </p>

                <ul class="mt-2 list-disc pl-5 text-sm text-red-600">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST"
              action="{{ route('register') }}"
              enctype="multipart/form-data"
              class="space-y-6">

            @csrf

            {{-- Personal Information --}}
            <div>
                <h2 class="mb-4 border-b border-gray-200 pb-2 text-lg font-semibold text-gray-800">
                    Personal Information
                </h2>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                    {{-- Name --}}
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700">
                            Name
                        </label>

                        <input
                            id="name"
                            name="name"
                            type="text"
                            value="{{ old('name') }}"
                            autocomplete="name"
                            required
                            autofocus
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500"
                        >

                        @error('name')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Mobile --}}
                    <div>
                        <label for="mobile" class="block text-sm font-medium text-gray-700">
                            Mobile
                        </label>

                        <input
                            id="mobile"
                            name="mobile"
                            type="tel"
                            value="{{ old('mobile') }}"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500"
                        >

                        @error('mobile')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Telephone --}}
                    <div>
                        <label for="tel" class="block text-sm font-medium text-gray-700">
                            Telephone
                        </label>

                        <input
                            id="tel"
                            name="tel"
                            type="tel"
                            value="{{ old('tel') }}"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500"
                        >

                        @error('tel')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700">
                            Email
                        </label>

                        <input
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            autocomplete="username"
                            required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500"
                        >

                        @error('email')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Password --}}
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700">
                            Password
                        </label>

                        <input
                            id="password"
                            name="password"
                            type="password"
                            autocomplete="new-password"
                            required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500"
                        >

                        @error('password')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Confirm Password --}}
                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700">
                            Confirm Password
                        </label>

                        <input
                            id="password_confirmation"
                            name="password_confirmation"
                            type="password"
                            autocomplete="new-password"
                            required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500"
                        >

                        @error('password_confirmation')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                </div>
            </div>

            {{-- Professional Information --}}
            <div>
                <h2 class="mb-4 border-b border-gray-200 pb-2 text-lg font-semibold text-gray-800">
                    Professional & Clinic Information
                </h2>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                    {{-- Professional Title --}}
                    <div>
                        <label for="prof_tittle" class="block text-sm font-medium text-gray-700">
                            Professional Title
                        </label>

                        <input
                            id="prof_tittle"
                            name="prof_tittle"
                            type="text"
                            value="{{ old('prof_tittle') }}"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500"
                        >

                        @error('prof_tittle')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Clinic Name --}}
                    <div>
                        <label for="clinic_name" class="block text-sm font-medium text-gray-700">
                            Clinic Name
                        </label>

                        <input
                            id="clinic_name"
                            name="clinic_name"
                            type="text"
                            value="{{ old('clinic_name') }}"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500"
                        >

                        @error('clinic_name')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Clinic Address --}}
                    <div>
                        <label for="clinic_address" class="block text-sm font-medium text-gray-700">
                            Clinic Address
                        </label>

                        <input
                            id="clinic_address"
                            name="clinic_address"
                            type="text"
                            value="{{ old('clinic_address') }}"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500"
                        >

                        @error('clinic_address')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Clinic Contact --}}
                    <div>
                        <label for="clinic_contact" class="block text-sm font-medium text-gray-700">
                            Clinic Contact
                        </label>

                        <input
                            id="clinic_contact"
                            name="clinic_contact"
                            type="tel"
                            value="{{ old('clinic_contact') }}"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500"
                        >

                        @error('clinic_contact')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- WhatsApp --}}
                    <div>
                        <label for="whatsapp" class="block text-sm font-medium text-gray-700">
                            WhatsApp
                        </label>

                        <input
                            id="whatsapp"
                            name="whatsapp"
                            type="tel"
                            value="{{ old('whatsapp') }}"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500"
                        >

                        @error('whatsapp')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Clinic Slogan --}}
                    <div>
                        <label for="clinic_slogan" class="block text-sm font-medium text-gray-700">
                            Clinic Slogan
                        </label>

                        <input
                            id="clinic_slogan"
                            name="clinic_slogan"
                            type="text"
                            value="{{ old('clinic_slogan') }}"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500"
                        >

                        @error('clinic_slogan')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Clinic Logo --}}
                    <div class="sm:col-span-2">
                        <label for="clinic_logo_path" class="block text-sm font-medium text-gray-700">
                            Clinic Logo
                        </label>

                        <input
                            id="clinic_logo_path"
                            name="clinic_logo_path"
                            type="file"
                            accept="image/*"
                            class="mt-1 block w-full rounded-md border border-gray-300 bg-white text-sm text-gray-700 file:mr-4 file:rounded-md file:border-0 file:bg-green-50 file:px-4 file:py-2 file:text-sm file:font-medium file:text-green-700 hover:file:bg-green-100"
                        >

                        @error('clinic_logo_path')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                </div>
            </div>

            {{-- Appearance / Branding --}}
            <div>
                <h2 class="mb-4 border-b border-gray-200 pb-2 text-lg font-semibold text-gray-800">
                    Clinic Appearance
                </h2>

                <div class="grid grid-cols-2 gap-4 sm:grid-cols-4">

                    {{-- Page Background --}}
                    <div class="rounded-lg bg-gray-50 p-3 text-center">
                        <label for="page_bkg_clr" class="block text-xs font-medium text-gray-700">
                            Page Background
                        </label>

                        <input
                            id="page_bkg_clr"
                            name="page_bkg_clr"
                            type="color"
                            value="{{ old('page_bkg_clr', '#f9fafb') }}"
                            class="mx-auto mt-2 h-10 w-16 cursor-pointer"
                        >

                        @error('page_bkg_clr')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Text Color --}}
                    <div class="rounded-lg bg-gray-50 p-3 text-center">
                        <label for="text_clr" class="block text-xs font-medium text-gray-700">
                            Text Color
                        </label>

                        <input
                            id="text_clr"
                            name="text_clr"
                            type="color"
                            value="{{ old('text_clr', '#1f2937') }}"
                            class="mx-auto mt-2 h-10 w-16 cursor-pointer"
                        >

                        @error('text_clr')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Card Background --}}
                    <div class="rounded-lg bg-gray-50 p-3 text-center">
                        <label for="card_bkg_clr" class="block text-xs font-medium text-gray-700">
                            Card Background
                        </label>

                        <input
                            id="card_bkg_clr"
                            name="card_bkg_clr"
                            type="color"
                            value="{{ old('card_bkg_clr', '#ffffff') }}"
                            class="mx-auto mt-2 h-10 w-16 cursor-pointer"
                        >

                        @error('card_bkg_clr')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Header Background --}}
                    <div class="rounded-lg bg-gray-50 p-3 text-center">
                        <label for="hdr_bkg_clr" class="block text-xs font-medium text-gray-700">
                            Header Background
                        </label>

                        <input
                            id="hdr_bkg_clr"
                            name="hdr_bkg_clr"
                            type="color"
                            value="{{ old('hdr_bkg_clr', '#16a34a') }}"
                            class="mx-auto mt-2 h-10 w-16 cursor-pointer"
                        >

                        @error('hdr_bkg_clr')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Header Text --}}
                    <div class="rounded-lg bg-gray-50 p-3 text-center">
                        <label for="hdr_text_clr" class="block text-xs font-medium text-gray-700">
                            Header Text
                        </label>

                        <input
                            id="hdr_text_clr"
                            name="hdr_text_clr"
                            type="color"
                            value="{{ old('hdr_text_clr', '#ffffff') }}"
                            class="mx-auto mt-2 h-10 w-16 cursor-pointer"
                        >

                        @error('hdr_text_clr')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Footer Background --}}
                    <div class="rounded-lg bg-gray-50 p-3 text-center">
                        <label for="footer_bkg_clr" class="block text-xs font-medium text-gray-700">
                            Footer Background
                        </label>

                        <input
                            id="footer_bkg_clr"
                            name="footer_bkg_clr"
                            type="color"
                            value="{{ old('footer_bkg_clr', '#166534') }}"
                            class="mx-auto mt-2 h-10 w-16 cursor-pointer"
                        >

                        @error('footer_bkg_clr')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Footer Text --}}
                    <div class="rounded-lg bg-gray-50 p-3 text-center">
                        <label for="footer_text_clr" class="block text-xs font-medium text-gray-700">
                            Footer Text
                        </label>

                        <input
                            id="footer_text_clr"
                            name="footer_text_clr"
                            type="color"
                            value="{{ old('footer_text_clr', '#ffffff') }}"
                            class="mx-auto mt-2 h-10 w-16 cursor-pointer"
                        >

                        @error('footer_text_clr')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                </div>
            </div>

            {{-- Buttons --}}
            <div class="flex flex-col-reverse gap-3 border-t border-gray-200 pt-6 sm:flex-row sm:items-center sm:justify-end">

                <a
                    href="{{ route('login') }}"
                    class="text-center text-sm font-medium text-gray-600 hover:text-gray-900"
                >
                    Already registered?
                </a>

                <button
                    type="submit"
                    class="rounded-md bg-green-600 px-6 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2"
                >
                    Register
                </button>

            </div>

        </form>
    </div>

    {{-- Footer --}}
    <p class="mt-6 text-center text-sm text-gray-500">
        {{ config('app.name') }}
    </p>

</div>
```

</div>
@endsection
