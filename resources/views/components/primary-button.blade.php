<button {{ $attributes->merge(['type' => 'submit', 'class' => 'glass-btn-primary inline-flex items-center px-5 py-2.5 text-sm']) }}>
    {{ $slot }}
</button>
