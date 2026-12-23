@props(['action'])

<form action="{{ $action }}" method="POST" class="inline-flex"
    onsubmit="return confirm('Are you sure you want to delete this record?')">
    @csrf
    @method('DELETE')
    <button type="submit" class="min-h-10 cursor-pointer rounded-md px-2 font-semibold text-red-700 hover:bg-red-50 hover:text-red-800">Delete</button>
</form>
