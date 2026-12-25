@props(['align' => 'right', 'width' => '48'])

@php
    $alignmentClasses = [
        'left' => 'origin-top-left left-0',
        'right' => 'origin-top-right right-0',
    ][$align];

    $widthClass = [
        '48' => 'w-48',
        '64' => 'w-64',
    ][$width] ?? 'w-48';
@endphp

<div class="relative">
    <div onclick="document.getElementById('dropdown-content').classList.toggle('hidden')">
        {{ $trigger }}
    </div>

    <div id="dropdown-content" class="absolute mt-2 hidden bg-white dark:bg-gray-800 rounded-md shadow-lg z-50">
        {{ $slot }}
    </div>
</div>

