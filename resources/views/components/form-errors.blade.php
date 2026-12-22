@if ($errors->any())
    <div {{ $attributes->merge(['class' => 'form-error-summary']) }} role="alert" data-form-errors>
        <div class="flex items-start gap-3">
            <span class="grid size-8 shrink-0 place-items-center rounded-full bg-rose-100 text-rose-700">
                <x-icon name="close" class="size-4" />
            </span>
            <div>
                <strong class="block text-sm text-rose-900">Vui lòng kiểm tra lại thông tin</strong>
                <p class="mt-1 text-xs leading-5 text-rose-700">{{ $errors->first() }}</p>
            </div>
        </div>
    </div>
@endif
