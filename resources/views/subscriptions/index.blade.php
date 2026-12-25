@php
    $role = [auth()->user()->role];
    $layout = $role == 'admin' ? 'layout.main' : 'layout.inner';
    if (Storage::exists('settings.json')) {
        $settings = json_decode(Storage::get('settings.json'), true);
    } else {
        'error';
    }

@endphp
@extends($layout)
@section('title', 'Subscriptions')
@section('content')
<div class="bg-white shadow rounded-lg p-6 mt-8">
    <h2 class="text-lg font-semibold text-gray-900 mb-4">Manage Subscriptions</h2>

    <div class="overflow-x-auto">
        <table class=" divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-2 text-center text-xs font-medium text-gray-500 uppercase">User</th>
                    <th class="px-4 py-2 text-center text-xs font-medium text-gray-500 uppercase">Package</th>
                    <th class="px-4 py-2 text-center text-xs font-medium text-gray-500 uppercase">Duration</th>
                    <th class="px-4 py-2 text-center text-xs font-medium text-gray-500 uppercase">Price</th>
                     <th class="px-4 py-2 text-center text-xs font-medium text-gray-500 uppercase">Payment Details</th>
                    <th class="px-4 py-2 text-center text-xs font-medium text-gray-500 uppercase ">Paid</th>
                    <th class="px-4 py-2 text-center text-xs font-medium text-gray-500 uppercase">Actions</th>
                     <th class="px-4 py-2 text-center text-xs font-medium text-gray-500 uppercase">Started</th>
                      <th class="px-4 py-2 text-center text-xs font-medium text-gray-500 uppercase">Ended</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 bg-white">
                @foreach ($subscriptions as $subscription)
                    <tr>
                        <td class="px-4 py-2 text-center text-sm text-gray-700">{{ $subscription->user->name }}</td>
                        <td class="px-4 py-2 text-center text-sm text-gray-700">{{ $subscription->subscriptionPackage->subscriptionType->type }}</td>
                        <td class="px-4 py-2 text-center text-sm text-gray-700">{{ $subscription->subscriptionPackage->period_months }} months</td>
                        <td class="px-4 py-2 text-center text-sm text-gray-700">{{ $subscription->subscriptionPackage->price }} EGP</td>
                        <td class="px-4 py-2 text-center text-sm text-gray-700">{{ $subscription->payment_details ?? 'N/A' }}</td>
                        <td class="px-4 py-2 text-center text-sm">
                            @if ($subscription->paied)
                                <span class="px-2 py-1 text-xs font-semibold text-green-800 bg-green-100 rounded-full">Paid</span>
                            @else
                                <span class="px-2 py-1 text-xs font-semibold text-red-800 bg-red-100 rounded-full">Unpaid</span>
                            @endif
                        </td>
                        <td class="px-4 py-2 text-sm">
                            @if (!$subscription->paied)
                                <form action="{{ route('admin.subscriptions.markPaid', $subscription->id) }}" method="POST">
                                    @csrf
                                    <button type="submit"
                                        class="px-3 py-1 text-xs font-medium text-white bg-blue-600 rounded hover:bg-blue-700">
                                        Mark Paid
                                    </button>
                                </form>
                            @endif
                        </td>
                          <td class="px-4 py-2 text-center text-sm text-gray-700">{{ $subscription->start ?? 'N/A' }}</td>
                            <td class="px-4 py-2 text-center text-sm {{ isset($subscription->end) && \Carbon\Carbon::parse($subscription->end)->isPast() ? 'text-red-600 font-semibold' : 'text-green-500' }}">
    {{ $subscription->end ?? 'N/A' }}
</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
