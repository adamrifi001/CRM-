<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-6 py-3 bg-[#2E86C1] border border-transparent rounded-xl font-bold text-xs text-white uppercase tracking-widest hover:bg-[#2874A6] focus:bg-[#2874A6] active:bg-[#1E3A5F] focus:outline-none focus:ring-2 focus:ring-[#2E86C1] focus:ring-offset-2 transition ease-in-out duration-150 shadow-md shadow-blue-500/10']) }}>
    {{ $slot }}
</button>
