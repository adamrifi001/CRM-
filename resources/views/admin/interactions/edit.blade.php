<x-admin-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-2">
            <a href="{{ route('admin.interactions.index') }}" class="text-gray-400 hover:text-[#2E86C1] transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
            </a>
            <span>Edit Interaction Log</span>
        </div>
    </x-slot>

    <div class="max-w-3xl mx-auto">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-8 py-6 border-b border-gray-50">
                <h2 class="text-xl font-bold text-gray-900">Update Activity</h2>
                <p class="text-sm text-gray-500 mt-1">Modify the recorded interaction details below.</p>
            </div>
            
            <form action="{{ route('admin.interactions.update', $interaction) }}" method="POST" class="p-8 space-y-6">
                @csrf
                @method('PUT')
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Client Selection -->
                    <div class="col-span-2 md:col-span-1">
                        <label for="client_id" class="block text-sm font-semibold text-gray-700 mb-2">Client <span class="text-red-500">*</span></label>
                        <select name="client_id" id="client_id" required
                                class="block w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#2E86C1]/20 focus:border-[#2E86C1] transition-all duration-200 @error('client_id') border-red-500 @enderror">
                            @foreach($clients as $client)
                                <option value="{{ $client->id }}" {{ old('client_id', $interaction->client_id) == $client->id ? 'selected' : '' }}>{{ $client->name }}</option>
                            @endforeach
                        </select>
                        @error('client_id')
                            <p class="mt-1 text-xs text-red-500 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Deal Selection (Optional) -->
                    <div class="col-span-2 md:col-span-1">
                        <label for="deal_id" class="block text-sm font-semibold text-gray-700 mb-2">Associated Deal (Optional)</label>
                        <select name="deal_id" id="deal_id"
                                class="block w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#2E86C1]/20 focus:border-[#2E86C1] transition-all duration-200 @error('deal_id') border-red-500 @enderror">
                            <option value="">-- General / No Deal --</option>
                            @foreach($deals as $deal)
                                <option value="{{ $deal->id }}" 
                                        data-client-id="{{ $deal->client_id }}"
                                        {{ old('deal_id', $interaction->deal_id) == $deal->id ? 'selected' : '' }}
                                        style="{{ old('client_id', $interaction->client_id) == $deal->client_id ? 'display: block;' : 'display: none;' }}">
                                    {{ $deal->title }}
                                </option>
                            @endforeach
                        </select>
                        @error('deal_id')
                            <p class="mt-1 text-xs text-red-500 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Type -->
                    <div class="col-span-2 md:col-span-1">
                        <label for="type" class="block text-sm font-semibold text-gray-700 mb-2">Interaction Type <span class="text-red-500">*</span></label>
                        <select name="type" id="type" required
                                class="block w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#2E86C1]/20 focus:border-[#2E86C1] transition-all duration-200 @error('type') border-red-500 @enderror">
                            <option value="call" {{ old('type', $interaction->type) == 'call' ? 'selected' : '' }}>Phone Call</option>
                            <option value="email" {{ old('type', $interaction->type) == 'email' ? 'selected' : '' }}>Email</option>
                            <option value="meeting" {{ old('type', $interaction->type) == 'meeting' ? 'selected' : '' }}>Meeting</option>
                            <option value="other" {{ old('type', $interaction->type) == 'other' ? 'selected' : '' }}>Other</option>
                        </select>
                        @error('type')
                            <p class="mt-1 text-xs text-red-500 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Interaction Date -->
                    <div class="col-span-2 md:col-span-1">
                        <label for="interaction_date" class="block text-sm font-semibold text-gray-700 mb-2">Date & Time <span class="text-red-500">*</span></label>
                        <input type="datetime-local" name="interaction_date" id="interaction_date" value="{{ old('interaction_date', $interaction->interaction_date ? $interaction->interaction_date->format('Y-m-d\TH:i') : '') }}" required
                               class="block w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#2E86C1]/20 focus:border-[#2E86C1] transition-all duration-200 @error('interaction_date') border-red-500 @enderror">
                        @error('interaction_date')
                            <p class="mt-1 text-xs text-red-500 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div class="col-span-2">
                        <label for="description" class="block text-sm font-semibold text-gray-700 mb-2">Description / Discussion Notes <span class="text-red-500">*</span></label>
                        <textarea name="description" id="description" rows="4" required
                                  class="block w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#2E86C1]/20 focus:border-[#2E86C1] transition-all duration-200 @error('description') border-red-500 @enderror"
                                  placeholder="Summary of what was discussed...">{{ old('description', $interaction->description) }}</textarea>
                        @error('description')
                            <p class="mt-1 text-xs text-red-500 font-medium">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="pt-4 flex items-center justify-end space-x-4 border-t border-gray-50 mt-8">
                    <a href="{{ route('admin.interactions.index') }}" class="px-6 py-3 rounded-xl text-sm font-bold text-gray-600 hover:bg-gray-100 transition-all duration-200">
                        Cancel
                    </a>
                    <button type="submit" class="bg-[#2E86C1] hover:bg-[#2874A6] text-white px-8 py-3 rounded-xl text-sm font-bold shadow-lg shadow-blue-500/20 transform active:scale-95 transition-all duration-200">
                        Update Log
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const clientSelect = document.getElementById('client_id');
            const dealSelect = document.getElementById('deal_id');
            const dealOptions = dealSelect.querySelectorAll('option');

            function filterDeals() {
                const clientId = clientSelect.value;

                dealOptions.forEach(option => {
                    if (option.value === "") {
                        option.style.display = 'block';
                        return;
                    }

                    if (option.getAttribute('data-client-id') === clientId) {
                        option.style.display = 'block';
                    } else {
                        option.style.display = 'none';
                        if (dealSelect.value === option.value) {
                            dealSelect.value = "";
                        }
                    }
                });
            }

            clientSelect.addEventListener('change', filterDeals);
            
            // Initial filter in case of validation errors or pre-filled data
            if (clientSelect.value) {
                filterDeals();
            }
        });
    </script>
</x-admin-layout>
