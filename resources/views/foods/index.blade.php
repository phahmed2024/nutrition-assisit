@extends('layout.main')

@section('content')
    <div class="container mx-auto px-4 py-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-800">Foods Items</h1>
            <a href="{{ route('foods.create') }}"
                class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg shadow-md transition duration-200">
                + Add New Item
            </a>
        </div>

        @if (session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4 rounded" role="alert">
                <p>{{ session('success') }}</p>
            </div>
        @endif

        @if (session('error'))
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4 rounded" role="alert">
                <p>{{ session('error') }}</p>
            </div>
        @endif

        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Arabic Name</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Food category</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Doses
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($foods as $food)
                            <tr class="hover:bg-gray-50 transition duration-150">
                                <td class="px-6 py-2 whitespace-nowrap text-gray-900">{{ $food->id }}</td>
                                <td class="px-6 py-2 whitespace-nowrap font-medium text-gray-900">
                                    {{ $food->name }}</td>
                                <td class="px-6 py-2 whitespace-nowrap text-gray-600">{{ $food->ar_name ?? 'N/A' }}
                                </td>
                                <td class="px-6 py-2 whitespace-nowrap text-gray-600">
                                    {{ $food->foodCategory ? $food->foodCategory->name . ' - ' . $food->foodCategory->ar_name : 'Other - أخرى' }}
                                </td>
                                <td class="px-6 py-2 text-sm text-gray-600">
                                    @if (isset($food->foodDoses) && $food->foodDoses->count() > 0)
                                        <div class="space-y-1">

                                            @foreach ($food->foodDoses as $dose)
                                                <span
                                                    class="inline-block bg-blue-100 text-blue-800 px-2 py-1 rounded text-sm">
                                                    {{ $dose->doseForm->name }}{{ $dose->doseForm->ar_name ? ' (' . $dose->doseForm->ar_name . ')' : '' }}:
                                                    {{ \App\Helpers\NumberHelper::decimalToFraction($dose->amount) ?? '0' }}
                                                </span>
                                            @endforeach
                                        </div>
                                    @else
                                        <span class="text-gray-400 text-sm">No doses</span>
                                    @endif
                                </td>
                                <td class="px-6 py-2 whitespace-nowrap font-medium">
                                    <div class="flex items-center p-2 gap-2">
                                        <a href="{{ route('foods.edit', $food->id) }}"
                                            class="inline-block px-4 py-2 text-sm font-medium text-yellow-700 bg-yellow-100 border border-yellow-300 rounded-lg hover:bg-yellow-200 hover:border-yellow-400 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:ring-offset-2 transition duration-150 ease-in-out min-w-[70px] text-center">
                                            <svg class="inline-block w-4 h-4 mr-1.5 -mt-0.5" fill="none"
                                                stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                                </path>
                                            </svg>
                                            Edit
                                        </a>

                                        <form action="{{ route('foods.destroy', $food->id) }}" method="POST"
                                            class="contents"
                                            onsubmit="return confirm('Are you sure you want to delete this food?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="inline-block px-4 py-2 text-sm font-medium text-red-700 bg-red-100 border border-red-300 rounded-lg hover:bg-red-200 hover:border-red-400 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition duration-150 ease-in-out min-w-[70px] text-center">
                                                <svg class="inline-block w-4 h-4 mr-1.5 -mt-0.5" fill="none"
                                                    stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                    </path>
                                                </svg>
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty'
                            <tr>
                                <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                                    No food items found. Click "Add New Item" to create one.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if (isset($foods) && method_exists($foods, 'links'))
                <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                    {{ $foods->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
