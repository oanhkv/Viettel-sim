@props(['messages', 'field' => null])
@if ($messages)
    <div
        {{ $attributes->merge(['class' => 'form-error']) }}
        data-field-error
        @if($field) data-error-field="{{ $field }}" @endif
        role="alert"
    >
        <x-icon name="close" class="mt-0.5 size-3.5 shrink-0" />
        <span>{{ is_array($messages) ? $messages[0] : $messages }}</span>
    </div>
@endif
