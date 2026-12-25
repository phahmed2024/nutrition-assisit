@php
    $role = [auth()->user()->role];
    $layout = $role == 'admin' ? 'layout.main' : 'layout.inner';

@endphp
@extends($layout)
@section('content')
    <div class="bg-white shadow rounded-lg p-6 mt-8 max-w-96">
        <h2 class="text-lg font-semibold text-gray-900">Add New Subscription</h2>

        <form method="POST" action="{{ route('subscriptions.store') }}" class="mt-4 space-y-4">
            @csrf
            <div class="ml-4">
                <!-- Subscription Type -->
                <div>
                    <label for="subscription_type_id" class="block text-sm font-medium text-gray-700">
                        Subscription Type
                    </label>
                    <select id="subscription_type_id" "
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            <option value="">-- Select Type --</option>
                             @foreach ($subscriptionTypes as $subscriptionType)
                        <option value="{{ $subscriptionType->id }}" data-description="{{ $subscriptionType->description }}">
                            {{ $subscriptionType->type }}
                        </option>
                        @endforeach
                    </select>
                    @error('subscription_type_id')
                        <span class="text-sm text-red-600">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Details div -->
                <div id="subscription-description" class="mt-3 p-3 border rounded bg-gray-50 text-sm text-gray-700">
                    Select a subscription type to see details.
                </div>

                <!-- Package Select -->
                <div class="mb-4">
                    <label for="subscription_package_id" class="block text-sm font-medium text-gray-700">
                        Package
                    </label>
                    <select id="subscription_package_id" name="subscription_package_id"
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                        <option value="">-- Select Package --</option>
                        @foreach ($subscriptionTypes as $type)
                            @foreach ($type->subscriptionPackages as $subscriptionPackage)
                                <option value="{{ $subscriptionPackage->id }}" data-type="{{ $type->id }}"
                                    data-duration="{{ $subscriptionPackage->period_months }}"
                                    data-price="{{ $subscriptionPackage->price }}">
                                    {{ $subscriptionPackage->period_months }} months - {{ $subscriptionPackage->price }}
                                    EGP
                                </option>
                            @endforeach
                        @endforeach
                    </select>
                </div>

                <!-- Package Details -->

                <input hidden type="text" id="duration_months" name="duration_months" readonly>
                <input hidden type="text" id="price" name="price" readonly>

            </div>

            <!-- Payment Details -->
            <div>
                <label for="payment_details" class="block text-sm font-medium text-gray-700">Payment Details</label>
                <textarea id="payment_details" required name="payment_details"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"></textarea>
                @error('payment_details')
                    <span class="text-sm text-red-600">{{ $message }}</span>
                @enderror
            </div>

            <input type="hidden" name="user_id" value="{{ auth()->id() }}">

            <button type="submit"
                class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md
                   font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500
                   focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                Save Subscription
            </button>
        </form>
    </div>

    <script>
        document.getElementById('subscription_type_id').addEventListener('change', function() {
            let selectedType = this.value;
            let description = this.options[this.selectedIndex].getAttribute('data-description');

            // Update description
            document.getElementById('subscription-description').textContent = description;

            // Filter packages by type
            let packageSelect = document.getElementById('subscription_package_id');
            Array.from(packageSelect.options).forEach(option => {
                if (!option.value) return; // skip placeholder
                option.hidden = option.getAttribute('data-type') !== selectedType;
            });

            // Reset package + details
            packageSelect.value = "";
            document.getElementById('duration_months').value = "";
            document.getElementById('price').value = "";
        });

        document.getElementById('subscription_package_id').addEventListener('change', function() {
            let selectedOption = this.options[this.selectedIndex];
            if (!selectedOption.value) return;

            let duration = selectedOption.getAttribute('data-duration');
            let price = selectedOption.getAttribute('data-price');

            document.getElementById('duration_months').value = duration;
            document.getElementById('price').value = price;
        });
    </script>
@endsection
