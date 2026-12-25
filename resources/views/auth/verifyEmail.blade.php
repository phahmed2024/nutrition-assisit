@extends('layout.basic')

@section('title', 'Verify Email')

@section('content')
<div class="min-h-full flex items-center justify-center px-4 py-8 bg-gray-50 dark:bg-gray-900">
    <div class="w-full max-w-md bg-white dark:bg-gray-800 rounded-xl shadow-md p-6 sm:p-8">

        <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">
            Verify Your Email
        </h2>

        <p class="text-sm text-gray-600 dark:text-gray-300 mb-6">
            Thanks for signing up! Before getting started, please verify your email
            address by clicking the link we just emailed you.
        </p>

        @if (session('status') === 'verification-link-sent')
            <div class="mb-5 rounded-lg bg-green-50 border border-green-200 p-4 text-sm text-green-700">
                A new verification link has been sent to your email address.
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-5 rounded-lg bg-red-50 border border-red-200 p-4 text-sm text-red-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('verification.send') }}">
            @csrf

            <button
                type="submit"
                class="w-full rounded-md bg-green-600 px-4 py-2.5
                       text-white font-medium hover:bg-green-700"
            >
                Resend Verification Email
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}" class="mt-4">
            @csrf

            <button
                type="submit"
                class="w-full rounded-md border border-gray-300
                       px-4 py-2.5 text-gray-700
                       hover:bg-gray-50
                       dark:border-gray-600 dark:text-gray-200
                       dark:hover:bg-gray-700"
            >
                Log Out
            </button>
        </form>

    </div>
</div>
@endsection
