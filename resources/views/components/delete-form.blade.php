@props(['action', 'size' => 'md'])

<form action="{{ $action }}" method="POST" class="flex flex-col"
      onsubmit="return confirm('Are you sure you want to delete this record?')">
    @csrf
    @method('DELETE')
    <x-button type="submit" variant="danger" :size="$size">Delete</x-button>
</form>
