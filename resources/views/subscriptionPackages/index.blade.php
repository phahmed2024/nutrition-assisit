@php
    $role = [auth()->user()->role];
    $layout = $role == 'admin' ? 'layout.main' : 'layout.inner';

@endphp

@extends($layout)
@section('title', 'Subscription Packages')
@section('content')
    <div class="container max-w-sm">

        <!-- Subscription Type Select -->
        <div class="mb-4 ">
            <label for="subscription_type_id" class="block text-sm font-medium text-gray-700">
                Subscription Type
            </label>
            <select id="subscription_type_id" name="subscription_type_id"
                class="mt-1 p-2 block w-full border-gray-300 rounded-md shadow-sm">
                <option value="">-- Select Type --</option>
                @foreach ($subscriptionTypes as $type)
                    <option value="{{ $type->id }}"
                        data-description="{{ $type->description ?? 'No description available' }}"{{ old('subscription_type_id') == $type->id ? 'selected' : '' }}>
                        {{ $type->type }}
                    </option>
                @endforeach
            </select>
            <!-- Description Div -->
            <div id="type-description" class="mt-3 p-3 border rounded bg-gray-50 text-sm text-gray-700">
                Select a subscription type to see its description.
            </div>
        </div>

        <!-- Packages Container -->
        <div id="packages-container" class="space-y-4">
            <a href="{{ route('subscriptionpackages.create') }}"
                class="inline-block bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                Create New Package
            </a>
            @foreach ($subscriptionTypes as $type)
                <div class="package-group hidden" data-type="{{ $type->id }}">
                    {{-- <h3 class="text-lg font-semibold text-gray-800 mb-2">{{ $type->type }} Packages</h3> --}}

                    @foreach ($type->subscriptionPackages as $package)
                        {{-- <div class="p-4 border rounded bg-gray-50">
                            <p><strong>Duration:</strong> {{ $package->period_months }} months</p>
                            <p><strong>Price:</strong> {{ $package->price }} EGP</p>
                            <a href="{{ route('subscriptionpackages.edit', $package->id) }}" class="text-blue-500 hover:text-blue-700">Edit</a>
                        </div> --}}
                        <form action="{{ route('subscriptionpackages.update', $package->id) }}" method="POST"
                            class="p-4 border rounded bg-gray-50 space-y-3">
                            @csrf
                            @method('PUT')

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Duration (months)</label>
                                <input type="number" name="period_months" value="{{ $package->period_months }}"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Price (EGP)</label>
                                <input type="number" name="price" value="{{ $package->price }}"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            </div>

                            {{-- <div class="flex justify-between items-center"> --}}
                                <button type="submit"
                                    class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                                    Save
                                </button>
                                {{-- <a href="{{ route('subscriptionpackages.edit', $package->id) }}"
                                    class="text-blue-500 hover:text-blue-700">Advanced Edit</a> --}}
                            {{-- </div> --}}
                        </form>
                    @endforeach
                </div>
            @endforeach
        </div>

    </div>
    <script>
        document.getElementById('subscription_type_id').addEventListener('change', function() {
            let selectedOption = this.options[this.selectedIndex];
            let selectedType = this.value;
            let description = selectedOption.getAttribute('data-description');

            // Update description div
            let descDiv = document.getElementById('type-description');
            descDiv.textContent = description;

            // Hide all groups
            document.querySelectorAll('.package-group').forEach(group => {
                group.classList.add('hidden');
            });

            // Show the selected group
            if (selectedType) {
                let selectedGroup = document.querySelector(`.package-group[data-type="${selectedType}"]`);
                if (selectedGroup) {
                    selectedGroup.classList.remove('hidden');
                }
            }
        });
    </script>
@endsection
