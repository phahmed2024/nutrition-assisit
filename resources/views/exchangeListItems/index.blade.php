@extends('layout.main')

@section('content')
    @php
        // Helper to build sort links preserving all current query params
        $sortBy  = request('sort_by');
        $sortDir = request('sort_dir', 'asc');
        $sortLink = function ($column) use ($sortBy, $sortDir) {
            $nextDir = ($sortBy === $column && $sortDir === 'asc') ? 'desc' : 'asc';
            return route('exchangeListItems.index', array_merge(
                request()->except(['sort_by', 'sort_dir', 'page']),
                ['sort_by' => $column, 'sort_dir' => $nextDir]
            ));
        };
        $sortIcon = function ($column) use ($sortBy, $sortDir) {
            if ($sortBy !== $column) {
                return '<svg class="inline w-3 h-3 ml-1 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l4-4 4 4m0 6l-4 4-4-4"/></svg>';
            }
            return $sortDir === 'asc'
                ? '<svg class="inline w-3 h-3 ml-1 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/></svg>'
                : '<svg class="inline w-3 h-3 ml-1 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>';
        };
    @endphp

    <div class="container mx-auto px-4 py-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-800">Exchange List Items</h1>
            <a href="{{ route('exchangeListItems.create') }}"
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

        {{-- Filter bar --}}
        <div class="bg-white rounded-lg shadow mb-4 p-4">
            <form method="GET" action="{{ route('exchangeListItems.index') }}" id="filterForm"
                  class="grid grid-cols-1 md:grid-cols-4 gap-3 items-end">
                {{-- Preserve sorting --}}
                @if (request('sort_by'))
                    <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
                    <input type="hidden" name="sort_dir" value="{{ request('sort_dir') }}">
                @endif

                {{-- Name --}}
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Name</label>
                    <input type="text" name="name" value="{{ request('name') }}"
                           placeholder="Search name..."
                           class="w-full px-3 py-2 text-sm border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500" />
                </div>

                {{-- Arabic name --}}
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Arabic Name</label>
                    <input type="text" name="ar_name" value="{{ request('ar_name') }}"
                           placeholder="ابحث بالاسم العربي..." dir="auto"
                           class="w-full px-3 py-2 text-sm border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500" />
                </div>

                {{-- Food category only --}}
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Food Category</label>
                    <select name="food_category_id"
                            class="w-full px-3 py-2 text-sm border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">All Food Categories</option>
                        <option value="0" {{ request('food_category_id') === '0' ? 'selected' : '' }}>
                            Others - أخرى
                        </option>
                        @foreach ($foodCategories ?? [] as $fc)
                            <option value="{{ $fc->id }}"
                                {{ request('food_category_id') == $fc->id ? 'selected' : '' }}>
                                {{ $fc->name }}{{ $fc->ar_name ? ' - ' . $fc->ar_name : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Buttons --}}
                <div class="flex gap-2">
                    <button type="submit"
                            class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-md shadow transition">
                        Filter
                    </button>
                    <a href="{{ route('exchangeListItems.index') }}"
                       class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 text-sm font-semibold rounded-md transition">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full table-fixed divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    {{-- Name --}}
                    <th class="w-[16%] px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        <a href="{{ $sortLink('name') }}" class="inline-flex items-center hover:text-gray-800">
                            Name {!! $sortIcon('name') !!}
                        </a>
                    </th>

                    {{-- Arabic name --}}
                    <th class="w-[18%] px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        <a href="{{ $sortLink('ar_name') }}" class="inline-flex items-center hover:text-gray-800">
                            Arabic Name {!! $sortIcon('ar_name') !!}
                        </a>
                    </th>

                    {{-- Food category --}}
                    <th class="w-[18%] px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        <a href="{{ $sortLink('food_category') }}" class="inline-flex items-center hover:text-gray-800">
                            Food Category {!! $sortIcon('food_category') !!}
                        </a>
                    </th>

                    {{-- Doses --}}
                    <th class="w-[30%] px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Doses
                    </th>

                    {{-- Actions --}}
                    <th class="w-[18%] px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Actions
                    </th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($items as $item)
                    <tr class="hover:bg-gray-50 transition duration-150 align-middle">
                        {{-- Name --}}
                        <td class="px-3 py-2 align-middle text-gray-900 font-medium break-words">
                            {{ $item->name }}
                        </td>

                        {{-- Arabic name --}}
                        <td class="px-3 py-2 align-middle text-gray-600 break-words" dir="auto">
                            {{ $item->ar_name ?? 'N/A' }}
                        </td>

                        {{-- Food category --}}
                        <td class="px-3 py-2 align-middle text-gray-600 break-words">
                            {{ $item->foodCategory
                                ? $item->foodCategory->name . ' - ' . $item->foodCategory->ar_name
                                : 'Other - أخرى' }}
                        </td>

                        {{-- Doses --}}
                        <td class="px-3 py-2 align-middle text-sm text-gray-600">
                            @if ($item->exchangeListItemDoses && $item->exchangeListItemDoses->count() > 0)
                                <div class="flex flex-wrap gap-1">
                                    @foreach ($item->exchangeListItemDoses as $dose)
                                        <span class="inline-block max-w-full bg-blue-100 text-blue-800 px-2 py-1 rounded text-sm break-words">
                                            {{ $dose->doseForm->name }}{{ $dose->doseForm->ar_name ? ' (' . $dose->doseForm->ar_name . ')' : '' }}:
                                            {{ \App\Helpers\NumberHelper::decimalToFraction($dose->amount) ?? '0' }}
                                        </span>
                                    @endforeach
                                </div>
                            @else
                                <span class="text-gray-400 text-sm">No doses</span>
                            @endif
                        </td>

                        {{-- Actions --}}
                        <td class="px-3 py-2 align-middle font-medium">
                            <div class="flex  items-center gap-2">
                                <a href="{{ route('exchangeListItems.edit', $item->id) }}"
                                   class="inline-flex items-center px-3 py-2 text-sm font-medium text-yellow-700 bg-yellow-100 border border-yellow-300 rounded-lg hover:bg-yellow-200 hover:border-yellow-400 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:ring-offset-2 transition">
                                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                    Edit
                                </a>

                                <form action="{{ route('exchangeListItems.destroy', $item->id) }}" method="POST"
                                      class="contents"
                                      onsubmit="return confirm('Are you sure you want to delete this item?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="inline-flex items-center px-3 py-2 text-sm font-medium text-red-700 bg-red-100 border border-red-300 rounded-lg hover:bg-red-200 hover:border-red-400 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition">
                                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                            No exchange list items found. Click "Add New Item" to create one.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if (isset($items) && method_exists($items, 'links'))
        <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
            {{ $items->links() }}
        </div>
    @endif
</div>
    </div>
@endsection
