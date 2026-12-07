@props(['action', 'label' => 'Удалить', 'message' => 'Удалить запись?'])
<form method="POST" action="{{ $action }}" data-confirm="{{ $message }}" class="inline-form">
    @csrf @method('DELETE')
    <button class="text-button danger" type="submit">{{ $label }}</button>
</form>
