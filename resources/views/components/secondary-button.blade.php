<button {{ $attributes->merge(['type' => 'button', 'class' => 'secondary-button disabled:cursor-not-allowed disabled:opacity-50']) }}>
    {{ $slot }}
</button>
