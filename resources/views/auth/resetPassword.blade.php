@extends('layout.basic')

@section('title', 'Reset Password')

@section('content')
<div class="min-h-full flex items-center justify-center px-4 py-8 bg-gray-50 dark:bg-gray-900">
    <div class="w-full max-w-md bg-white dark:bg-gray-800 rounded-xl shadow-md p-6 sm:p-8">

        <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">
            Reset Password
        </h2>

        <p class="text-sm text-gray-600 dark:text-gray-300 mb-6">
            Enter your new password below.
        </p>

        @if ($errors->any())
            <div class="mb-4 rounded-lg bg-red-50 border border-red-200 p-4 text-sm text-red-700">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('password.store') }}">
            @csrf

            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <div class="mb-4">
                <label for="email"
                       class="block text-sm font-medium text-gray-700 dark:text-gray-200">
                    Email
                </label>

                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email', $request->email) }}"
                    required
                    autofocus
                    autocomplete="username"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm
                           focus:border-green-500 focus:ring-green-500
                           dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                >

                @error('email')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="password"
                       class="block text-sm font-medium text-gray-700 dark:text-gray-200">
                    New Password
                </label>

                <input
                    id="password"
                    name="password"
                    type="password"
                    required
                    autocomplete="new-password"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm
                           focus:border-green-500 focus:ring-green-500
                           dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                >

                @error('password')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label for="password_confirmation"
                       class="block text-sm font-medium text-gray-700 dark:text-gray-200">
                    Confirm New Password
                </label>

                <input
                    id="password_confirmation"
                    name="password_confirmation"
                    type="password"
                    required
                    autocomplete="new-password"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm
                           focus:border-green-500 focus:ring-green-500
                           dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                >
            </div>

            <button
                type="submit"
                class="w-full rounded-md bg-green-600 px-4 py-2.5
                       text-white font-medium hover:bg-green-700"
            >
                Reset Password
            </button>
        </form>

    </div>
</div>
@endsection
