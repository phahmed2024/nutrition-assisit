@php
    $role = [auth()->user()->role];
    $layout = $role == 'admin' ? 'layout.main' : 'layout.inner';

@endphp
@extends($layout)
@section('content')

    <div class="bg-white  shadow rounded-lg p-6">
        <a href="{{ route('subscriptions.create') }}" class="text-fuchsia-800 underline">New Subscription</a>
        <h2 class="text-lg font-semibold text-gray-900">Subscription Status</h2>

        @if ($subscriptions->count() > 0)
            @foreach ($subscriptions as $subscription)
                <div
                    class="mt-2 text-gray-700 flex flex-col sm:flex-row sm:flex-wrap gap-4 items-start sm:items-center border p-4 rounded-lg">
                    <div class="flex items-center gap-2">
                        <span class="font-medium">Type:</span>
                        <span class="font-bold bg-green-100 rounded-full px-2 py-1">
                            {{ $subscription->subscriptionPackage->subscriptionType->type }}
                        </span>
                    </div>

                    <div class="flex items-center gap-2">
                        <span class="font-medium">Duration:</span>
                        <span class="font-bold bg-green-100 rounded-full px-2 py-1">
                            {{ $subscription->subscriptionPackage->period_months }} month
                        </span>
                    </div>

                    <div class="flex items-center gap-2">
                        <span class="font-medium whitespace-nowrap">Created at:</span>
                        <span class="font-bold bg-green-100 rounded-full px-2 py-1 whitespace-nowrap">
                            {{ $subscription->created_at->format('Y-m-d') }}
                        </span>
                    </div>

                    @if ($subscription && $subscription->end && $subscription->end < now())
                        <div class="flex items-center gap-2"> <span class="font-medium whitespace-nowrap">Start:</span>
                            <span
                                class="font-bold bg-green-100 rounded-full px-2 py-1 whitespace-nowrap">{{ $subscription->start }}</span>
                            <span class="font-medium whitespace-nowrap">End:</span>
                            <span
                                class="font-bold bg-green-100 rounded-full px-2 py-1 whitespace-nowrap">{{ $subscription->end }}</span>
                        </div>

                        <span
                            class="inline-flex items-center px-3 py-1 text-sm font-medium text-red-800 bg-red-100 rounded-full">
                            Expired
                        </span>
                    @elseif ($subscription && $subscription->active)
                        <div class="flex flex-col sm:flex-row gap-2 items-center">
                            <span
                                class="inline-flex items-center px-3 py-1 text-sm font-medium text-green-800 bg-green-100 rounded-full">
                                Active
                            </span>
                            <span class="font-medium whitespace-nowrap">Start:</span>
                            <span
                                class="font-bold bg-green-100 rounded-full px-2 py-1 whitespace-nowrap">{{ $subscription->start }}</span>
                            <span class="font-medium whitespace-nowrap">End:</span>
                            <span
                                class="font-bold bg-green-100 rounded-full px-2 py-1 whitespace-nowrap">{{ $subscription->end }}</span>
                        </div>
                    @elseif ($subscription && !$subscription->active)
                        <form class="flex flex-col sm:flex-row gap-2 items-center"
                            action="{{ route('subscriptions.activate', $subscription->id) }}" method="POST">
                            @csrf
                            <div>
                                <span class="font-medium">State:</span>
                                <span class="font-bold bg-green-100 rounded-full px-2 py-1 whitespace-nowrap">
                                    Inactive
                                </span>
                            </div>
                            <button type="submit"
                                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-full">
                                Activate
                            </button>
                        </form>
                    @endif

                </div>
            @endforeach
        @else
            <p class="mt-2 text-gray-700">No Subscriptions</p>
        @endif

    </div>
@endsection
