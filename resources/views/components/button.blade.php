@props(['type' => 'primary'])

<button {{ $attributes->merge(['class' => "btn btn-$type"]) }}>
    {{ $slot }}
</button>

@once
    @push('styles')
        <style>
            .btn {
                padding: 6px 12px;
                border-radius: 4px;
                border: none;
                cursor: pointer;
            }
            .btn-primary {
                background-color: #3490dc;
                color: white;
            }
            .btn-danger {
                background-color: #e3342f;
                color: white;
            }
            .btn-success {
                background-color: #38c172;
                color: white;
            }
        </style>
    @endpush
@endonce
