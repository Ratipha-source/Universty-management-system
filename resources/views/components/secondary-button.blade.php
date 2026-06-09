<button {{ $attributes->merge(['type' => 'button', 'class' => 'glass-btn-secondary inline-flex items-center px-5 py-2.5 text-sm']) }}>
    {{ $slot }}
</button>
