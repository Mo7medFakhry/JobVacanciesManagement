<button {{ $attributes->merge(['type' => 'submit', 'class' => 'justify-center bg-gradient-to-r from-indigo-500 to-rose-500 text-white hover:bg-gradient-to-r hover:from-indigo-600 hover:to-rose-600 font-medium py-2 px-6 rounded-full transition duration-300']) }}>
    {{ $slot }}
</button>
