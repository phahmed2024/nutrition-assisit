@extends('layout.basic')

@section('content') <div class="min-h-screen bg-gray-50 flex items-center justify-center px-4 py-8"> <div class="w-full max-w-md">


        {{-- Logo / Brand --}}
        <div class="text-center mb-8">
            <div class="mx-auto w-24 h-16 sm:w-36 bg-green-100 rounded-full flex items-center justify-center mb-4">
                {{-- <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a3 3 0 006 0M9 5a3 3 0 013-3 3 3 0 013 3">
                    </path>
                </svg> --}}
                 <img src="{{ asset('images/nutrition_logo.jpg') }}"
                    alt="Nutrition Assist Logo">
            </div>

            <h1 class="text-3xl font-bold text-gray-800">
                Welcome Back
            </h1>

            <p class="text-gray-600 mt-2">
                Sign in to your nutrition dashboard
            </p>
        </div>

        {{-- Login Card --}}
        <div class="bg-white rounded-xl shadow-sm p-6 sm:p-8 border border-gray-100">

            @if (session('status'))
                <div class="mb-5 rounded-lg bg-green-50 border border-green-200 px-4 py-3">
                    <p class="text-sm font-medium text-green-700">
                        {{ session('status') }}
                    </p>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                {{-- Email --}}
                <div>
                    <label for="email"
                        class="block text-sm font-medium text-gray-700 mb-2">
                        Email
                    </label>

                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="username"
                        class="block w-full rounded-lg border-gray-300 shadow-sm
                               focus:border-green-500 focus:ring-green-500
                               text-gray-800"
                        placeholder="Enter your email"
                    >

                    @error('email')
                        <p class="mt-2 text-sm text-red-600">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Password --}}
                <div class="mt-5">
                    <div class="flex items-center justify-between mb-2">
                        <label for="password"
                            class="block text-sm font-medium text-gray-700">
                            Password
                        </label>

                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}"
                                class="text-sm font-medium text-green-600 hover:text-green-700">
                                Forgot password?
                            </a>
                        @endif
                    </div>

                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        class="block w-full rounded-lg border-gray-300 shadow-sm
                               focus:border-green-500 focus:ring-green-500
                               text-gray-800"
                        placeholder="Enter your password"
                    >

                    @error('password')
                        <p class="mt-2 text-sm text-red-600">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Remember Me --}}
                <div class="mt-5">
                    <label class="inline-flex items-center">
                        <input
                            type="checkbox"
                            name="remember"
                            class="rounded border-gray-300 text-green-600
                                   shadow-sm focus:ring-green-500"
                        >

                        <span class="ms-2 text-sm text-gray-600">
                            Remember me
                        </span>
                    </label>
                </div>

                {{-- Login Button --}}
                <div class="mt-6">
                    <button
                        type="submit"
                        class="w-full inline-flex justify-center items-center
                               px-4 py-3 bg-green-600 border border-transparent
                               rounded-lg font-semibold text-lg text-white
                               hover:bg-green-700
                               focus:outline-none focus:ring-2
                               focus:ring-green-500 focus:ring-offset-2
                               transition duration-150 ease-in-out"
                    >
                        Log In
                    </button>
                </div>
            </form>

            {{-- Register --}}
            @if (Route::has('register'))
                <div class="mt-6 pt-6 border-t border-gray-200 text-center">
                    <p class="text-sm text-gray-600">
                        Don't have an account?
                        <a href="{{ route('register') }}"
                            class="font-semibold text-green-600 hover:text-green-700">
                            Create an account
                        </a>
                    </p>
                </div>
            @endif

        </div>

        {{-- Footer --}}
        <div class="mt-6 text-center">
            <p class="text-sm text-gray-500">
                 {{ config('app.name') }}
            </p>
        </div>

    </div>
</div>

@endsection
