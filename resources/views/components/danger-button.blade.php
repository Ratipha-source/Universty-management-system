<button {{ $attributes->merge(['type' => 'submit', 'class' => 'glass-btn-danger inline-flex items-center px-5 py-2.5 text-sm']) }}>
    {{ $slot }}
</button>
