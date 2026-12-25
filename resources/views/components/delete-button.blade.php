<a href="#" onclick="event.preventDefault(); if(confirm('{{ $confirm }}')) document.getElementById('{{ $formId = 'delete-form-' . md5($action) }}').submit();" class="px-2 py-.5  shadow border rounded-lg border-gray-400 bg-gray-100 hover:bg-red-200 text-red-600 hover:underline">
    Delete
</a>

<form id="{{ $formId }}" action="{{ $action }}" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>
