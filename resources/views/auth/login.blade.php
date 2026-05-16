<x-guest-layout>
    <div class="mb-10">
        <h2 class="text-4xl font-black text-gray-900 mb-2">Sign In</h2>
        <p class="text-gray-500 font-medium">Access your administrative dashboard.</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-7">
        @csrf

        <!-- Email Address -->
        <div class="space-y-2">
            <x-input-label for="email" :value="__('Email')" class="text-xs font-black text-gray-400 uppercase tracking-widest ml-1" />
            <div class="group">
                <x-text-input id="email" 
                              class="block w-full px-5 py-4 bg-gray-50 border-gray-100 focus:bg-white focus:ring-4 focus:ring-[#2E86C1]/10 transition-all duration-300" 
                              type="email" 
                              name="email" 
                              :value="old('email')" 
                              required 
                              autofocus 
                              placeholder="admin@crm.com" />
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="space-y-2">
            <div class="flex justify-between items-center px-1">
                <x-input-label for="password" :value="__('Password')" class="text-xs font-black text-gray-400 uppercase tracking-widest" />
                @if (Route::has('password.request'))
                    <a class="text-xs font-bold text-[#2E86C1] hover:text-[#2874A6] transition-colors" href="{{ route('password.request') }}">
                        {{ __('Forgot?') }}
                    </a>
                @endif
            </div>
            <x-text-input id="password" 
                          class="block w-full px-5 py-4 bg-gray-50 border-gray-100 focus:bg-white focus:ring-4 focus:ring-[#2E86C1]/10 transition-all duration-300"
                          type="password"
                          name="password"
                          required 
                          placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="pt-4">
            <x-primary-button class="w-full justify-center py-5 text-sm tracking-[0.2em] font-black uppercase shadow-xl shadow-blue-500/20 transform hover:-translate-y-0.5 active:translate-y-0 transition-all duration-300">
                {{ __('Secure Login') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
