@props(['disabled' => false])

<input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'border-gray-200 focus:border-[#2E86C1] focus:ring-[#2E86C1]/20 rounded-xl shadow-sm transition-all duration-200']) !!}>
