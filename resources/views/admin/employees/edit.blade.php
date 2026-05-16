<x-admin-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.employees.index') }}" class="p-2 bg-white rounded-lg border border-gray-200 text-gray-500 hover:text-[#2E86C1] hover:border-[#2E86C1] transition-all duration-200">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
            </a>
            <div>
                <h2 class="text-xl font-bold text-[#1C2833]">Edit Employee Profile</h2>
                <p class="text-xs text-gray-500 uppercase tracking-widest font-semibold">Managing: {{ $employee->name }}</p>
            </div>
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto space-y-6">
        <form action="{{ route('admin.employees.update', $employee) }}" method="POST" class="space-y-6">
            @csrf
            @method('PATCH')

            <!-- Main Info Card -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-50 bg-gray-50/50 flex items-center gap-3">
                    <div class="p-2 bg-blue-50 rounded-lg text-[#2E86C1]">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    </div>
                    <h3 class="font-bold text-gray-800">Account Information</h3>
                </div>
                
                <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="name" class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Full Name</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $employee->name) }}" required 
                               pattern="[a-zA-Z\s]+" title="Only letters and spaces are allowed"
                               class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#2E86C1]/20 focus:border-[#2E86C1] transition-all duration-200 text-gray-900 font-medium @error('name') border-red-500 @enderror">
                        @error('name') <p class="mt-2 text-xs text-red-600 font-medium">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Email Address</label>
                        <input type="email" name="email" id="email" value="{{ old('email', $employee->email) }}" required 
                               class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#2E86C1]/20 focus:border-[#2E86C1] transition-all duration-200 text-gray-900 font-medium">
                        @error('email') <p class="mt-2 text-xs text-red-600 font-medium">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            <!-- Password Card -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-50 bg-gray-50/50 flex items-center gap-3">
                    <div class="p-2 bg-amber-50 rounded-lg text-amber-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-800">Security</h3>
                        <p class="text-xs text-gray-500 italic">Leave password fields empty to keep the current one.</p>
                    </div>
                </div>
                
                <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="password" class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">New Password</label>
                        <input type="password" name="password" id="password" 
                               class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#2E86C1]/20 focus:border-[#2E86C1] transition-all duration-200 text-gray-900 font-medium" placeholder="••••••••">
                        @error('password') <p class="mt-2 text-xs text-red-600 font-medium">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Confirm New Password</label>
                        <input type="password" name="password_confirmation" id="password_confirmation" 
                               class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#2E86C1]/20 focus:border-[#2E86C1] transition-all duration-200 text-gray-900 font-medium" placeholder="••••••••">
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-between pt-4">
                <button type="button" onclick="window.history.back()" class="text-sm font-bold text-gray-500 hover:text-gray-800 transition-colors px-4 py-2">
                    Cancel Changes
                </button>
                <button type="submit" class="bg-[#2E86C1] hover:bg-[#2874A6] text-white px-10 py-3 rounded-xl font-bold text-sm transition-all duration-200 shadow-lg shadow-blue-500/20 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    Save Employee Changes
                </button>
            </div>
        </form>
    </div>
</x-admin-layout>
