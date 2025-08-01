<button {{ $attributes->merge(['type' => 'submit', 'class' => 'btn bg-blue-500 hover:bg-blue-400']) }}>
    {{ $slot }}
</button>
