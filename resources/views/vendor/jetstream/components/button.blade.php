<button {{ $attributes->merge(['type' => 'submit', 'class' => 'bg-blue-500 rounded p-3 text-white flex items-center transition duration-75 ease-in-out']) }}>
    {{ $slot }}
</button>
