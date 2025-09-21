@props(['messages'])

@if ($messages)
    <ul {{ $attributes->merge(['class' => 'text-danger']) }}>
        @foreach ((array) $messages as $message)
            <li>{{ $message }}</li>
        @endforeach
    </ul>
@endif
{{-- @props(['message'])

@if ($message)
    <p {{ $attributes->merge(['class' => 'text-danger']) }} class="text-danger">{{ $message }}</p>
@endif --}}
