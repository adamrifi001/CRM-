<x-employee-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-2">
            <a href="{{ route('employee.clients.index') }}" class="text-gray-400 hover:text-[#2E86C1] transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
            </a>
            <span>Edit Client: {{ $client->name }}</span>
        </div>
    </x-slot>

    <div class="max-w-3xl mx-auto">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-8 py-6 border-b border-gray-50">
                <h2 class="text-xl font-bold text-gray-900">Update Information</h2>
                <p class="text-sm text-gray-500 mt-1">Modify the details of the client below.</p>
            </div>
            
            <form action="{{ route('employee.clients.update', $client) }}" method="POST" class="p-8 space-y-6">
                @csrf
                @method('PUT')
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Name -->
                    <div class="col-span-2">
                        <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">Full Name <span class="text-red-500">*</span></label>
                        <input type="text" name="name" id="name" value="{{ old('name', $client->name) }}" required
                               class="block w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#2E86C1]/20 focus:border-[#2E86C1] transition-all duration-200 @error('name') border-red-500 @enderror"
                               placeholder="e.g. John Doe">
                        @error('name')
                            <p class="mt-1 text-xs text-red-500 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">Email Address</label>
                        <input type="email" name="email" id="email" value="{{ old('email', $client->email) }}"
                               class="block w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#2E86C1]/20 focus:border-[#2E86C1] transition-all duration-200 @error('email') border-red-500 @enderror"
                               placeholder="john@example.com">
                        @error('email')
                            <p class="mt-1 text-xs text-red-500 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Phone -->
                    <div>
                        <label for="phone" class="block text-sm font-semibold text-gray-700 mb-2">Phone Number</label>
                        <input type="text" name="phone" id="phone" value="{{ old('phone', $client->phone) }}"
                               class="block w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#2E86C1]/20 focus:border-[#2E86C1] transition-all duration-200 @error('phone') border-red-500 @enderror"
                               placeholder="e.g. 0612345678">
                        @error('phone')
                            <p class="mt-1 text-xs text-red-500 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Company -->
                    <div class="col-span-2">
                        <label for="company" class="block text-sm font-semibold text-gray-700 mb-2">Company Name</label>
                        <input type="text" name="company" id="company" value="{{ old('company', $client->company) }}"
                               class="block w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#2E86C1]/20 focus:border-[#2E86C1] transition-all duration-200 @error('company') border-red-500 @enderror"
                               placeholder="e.g. Acme Corp">
                        @error('company')
                            <p class="mt-1 text-xs text-red-500 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Address -->
                    <div class="col-span-2">
                        <label for="address" class="block text-sm font-semibold text-gray-700 mb-2">Address</label>
                        <textarea name="address" id="address" rows="3"
                                  class="block w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#2E86C1]/20 focus:border-[#2E86C1] transition-all duration-200 @error('address') border-red-500 @enderror"
                                  placeholder="Enter physical address...">{{ old('address', $client->address) }}</textarea>
                        @error('address')
                            <p class="mt-1 text-xs text-red-500 font-medium">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="pt-4 flex items-center justify-end space-x-4 border-t border-gray-50 mt-8">
                    <a href="{{ route('employee.clients.index') }}" class="px-6 py-3 rounded-xl text-sm font-bold text-gray-600 hover:bg-gray-100 transition-all duration-200">
                        Cancel
                    </a>
                    <button type="submit" class="bg-[#2E86C1] hover:bg-[#2874A6] text-white px-8 py-3 rounded-xl text-sm font-bold shadow-lg shadow-blue-500/20 transform active:scale-95 transition-all duration-200">
                        Update Client
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-employee-layout>
