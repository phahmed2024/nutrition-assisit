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
@section('content')
    <div class="container max-w-lg mx-auto mt-8">

        <h2 class="text-2xl font-bold mb-6">Add Subscription Package</h2>

        <form action="{{ route('subscriptionpackages.store') }}" method="POST" class="space-y-6">
            @csrf

            <!-- Subscription Type -->
            <div>
                <label for="subscription_type_id" class="block text-sm font-medium text-gray-700">
                    Subscription Type
                </label>
                <select id="subscription_type_id" name="subscription_type_id"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    <option value="">-- Select Type --</option>
                    @foreach ($subscriptionTypes as $type)
                        <option value="{{ $type->id }}"
                            {{ old('subscription_type_id') == $type->id ? 'selected' : '' }}>
                            {{ $type->type }}
                        </option>
                    @endforeach
                </select>
                @error('subscription_type_id')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Period in Months -->
            <div>
                <label for="period_months" class="block text-sm font-medium text-gray-700">
                    Period (Months)
                </label>
                <input type="number" id="period_months" name="period_months" value="{{ old('period_months') }}"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                    placeholder="e.g. 6">
                @error('period_months')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Price -->
            <div>
                <label for="price" class="block text-sm font-medium text-gray-700">
                    Price (EGP)
                </label>
                <input type="number" id="price" name="price" value="{{ old('price') }}"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                    placeholder="e.g. 250">
                @error('price')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Submit Button -->
            <div>
                <button type="submit"
                    class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 focus:outline-none">
                    Save Package
                </button>
            </div>
        </form>
    </div>
@endsection
