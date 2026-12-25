@props(['name'])

<div x-data="{ show: false }"
     x-show="show"
     x-on:open-modal.window="if ($event.detail === '{{ $name }}') show = true"
     x-on:close.window="show = false"
     class="fixed inset-0 flex items-center justify-center bg-gray-900 bg-opacity-50"
     style="display: none;">
    <div {{ $attributes->merge(['class' => 'bg-white rounded-lg shadow-lg p-6']) }}>
        {{ $slot }}
    </div>
</div>
