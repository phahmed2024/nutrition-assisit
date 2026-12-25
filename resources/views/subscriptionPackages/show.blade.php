@php
    $role = [auth()->user()->role];
    $layout = $role == 'admin' ? 'layout.main' : 'layout.inner';

@endphp
@extends($layout)
@section('content')
<div class="bg-white shadow rounded-lg p-6">
    <h2 class="text-lg font-semibold text-gray-900">Subscription Status</h2>

    @if($subscription && $subscription->active && $subscription->end >= now())
        <p class="mt-2 text-gray-700">
            <span class="font-medium">Type:</span> {{ $subscription->type->type }}
        </p>
        <p class="mt-1 text-gray-700">
            <span class="font-medium">Valid Until:</span> {{ $subscription->end->format('d M Y') }}
        </p>
        <span class="inline-flex items-center px-3 py-1 mt-3 text-sm font-medium text-green-800 bg-green-100 rounded-full">
            Active
        </span>
    @else
        <p class="mt-2 text-gray-700">No active subscription.</p>
        <span class="inline-flex items-center px-3 py-1 mt-3 text-sm font-medium text-red-800 bg-red-100 rounded-full">
            Expired
        </span>
        <a href="{{ route('subscriptions.create') }}" class="underline">New Subscription</a>
    @endif
</div>
@endsection
