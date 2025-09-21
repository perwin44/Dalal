<div class="form_box">
    <label for="{{ $name }}"
        class="form-label mb-2 font-18 font-heading fw-600">{{ $label }} </label>
    <input {{ $attributes->merge(['class' => 'common-input border']) }}>
    <x-input-error :messages="$errors->first($name)" />
</div>
{{-- <div class="mb-3">
    <label class="form-label">{{ $label }}</label>
    <input type="{{ $type == null ? 'text' : $type }}"
    {{ $attributes }}
    {{ $attributes->class(['form-control', 'is-invalid' => $errors->has($name)]) }}
    placeholder="{{ $placeholder }}"
        value="{{ $value }}" name="{{ $name }}" />

    
    <x-input-error :message="$errors->first($name)" />
</div> --}}