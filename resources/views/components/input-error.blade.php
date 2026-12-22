@props(['messages'])
@if ($messages)
    <div {{ $attributes->merge(['class' => 'form-error']) }} role="alert">
        <x-icon name="close" class="mt-0.5 size-3.5 shrink-0" />
        <span>{{ is_array($messages) ? $messages[0] : $messages }}</span>
    </div>
@endif
