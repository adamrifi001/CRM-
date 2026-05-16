<x-admin-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-2">
            <a href="{{ route('admin.deals.index') }}" class="text-gray-400 hover:text-[#2E86C1] transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
            </a>
            <span>Edit Deal: {{ $client->name ?? '' }} - {{ $deal->title }}</span>
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-8 py-6 border-b border-gray-50 bg-gray-50/50">
                <h2 class="text-xl font-bold text-gray-900">Update Deal Details</h2>
                <p class="text-sm text-gray-500 mt-1">Modify the business opportunity parameters or reassign ownership.</p>
            </div>
            
            <form action="{{ route('admin.deals.update', $deal) }}" method="POST" class="p-8 space-y-8">
                @csrf
                @method('PUT')
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Title -->
                    <div class="col-span-2">
                        <label for="title" class="block text-sm font-semibold text-gray-700 mb-2">Deal Title <span class="text-red-500">*</span></label>
                        <input type="text" name="title" id="title" value="{{ old('title', $deal->title) }}" required
                               class="block w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#2E86C1]/20 focus:border-[#2E86C1] transition-all duration-200 @error('title') border-red-500 @enderror"
                               placeholder="e.g. Enterprise Software License">
                        @error('title')
                            <p class="mt-1 text-xs text-red-500 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Client Assignment -->
                    <div>
                        <label for="client_id" class="block text-sm font-semibold text-gray-700 mb-2">Client <span class="text-red-500">*</span></label>
                        <select name="client_id" id="client_id" required
                                class="block w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#2E86C1]/20 focus:border-[#2E86C1] transition-all duration-200 @error('client_id') border-red-500 @enderror">
                            <option value="">Select a client...</option>
                            @foreach($clients as $client)
                                <option value="{{ $client->id }}" {{ old('client_id', $deal->client_id) == $client->id ? 'selected' : '' }}>
                                    {{ $client->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('client_id')
                            <p class="mt-1 text-xs text-red-500 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Employee Assignment -->
                    <div>
                        <label for="user_id" class="block text-sm font-semibold text-gray-700 mb-2">Assign to Employee <span class="text-red-500">*</span></label>
                        <select name="user_id" id="user_id" required
                                class="block w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#2E86C1]/20 focus:border-[#2E86C1] transition-all duration-200 @error('user_id') border-red-500 @enderror">
                            <option value="">Select an employee...</option>
                            @foreach($employees as $employee)
                                <option value="{{ $employee->id }}" {{ old('user_id', $deal->user_id) == $employee->id ? 'selected' : '' }}>
                                    {{ $employee->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('user_id')
                            <p class="mt-1 text-xs text-red-500 font-medium">{{ $message }}</p>
                        @enderror
                    </div>


                    <!-- Price -->
                    <div>
                        <label for="price" class="block text-sm font-semibold text-gray-700 mb-2">Deal Value ($) <span class="text-red-500">*</span></label>
                        <input type="number" step="0.01" name="price" id="price" value="{{ old('price', $deal->price) }}" required
                               class="block w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#2E86C1]/20 focus:border-[#2E86C1] transition-all duration-200 @error('price') border-red-500 @enderror"
                               placeholder="0.00">
                        @error('price')
                            <p class="mt-1 text-xs text-red-500 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Status -->
                    <div>
                        <label for="status" class="block text-sm font-semibold text-gray-700 mb-2">Deal Status <span class="text-red-500">*</span></label>
                        <select name="status" id="status" required
                                class="block w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#2E86C1]/20 focus:border-[#2E86C1] transition-all duration-200 @error('status') border-red-500 @enderror">
                            <option value="new" {{ old('status', $deal->status) == 'new' ? 'selected' : '' }}>New</option>
                            <option value="in_progress" {{ old('status', $deal->status) == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                            <option value="won" {{ old('status', $deal->status) == 'won' ? 'selected' : '' }}>Won</option>
                            <option value="lost" {{ old('status', $deal->status) == 'lost' ? 'selected' : '' }}>Lost</option>
                        </select>
                        @error('status')
                            <p class="mt-1 text-xs text-red-500 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Expected Close Date -->
                    <div>
                        <label for="expected_close_date" class="block text-sm font-semibold text-gray-700 mb-2">Expected Close Date</label>
                        <input type="date" name="expected_close_date" id="expected_close_date" 
                               value="{{ old('expected_close_date', $deal->expected_close_date ? $deal->expected_close_date->format('Y-m-d') : '') }}"
                               class="block w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#2E86C1]/20 focus:border-[#2E86C1] transition-all duration-200 @error('expected_close_date') border-red-500 @enderror">
                        @error('expected_close_date')
                            <p class="mt-1 text-xs text-red-500 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div class="col-span-2">
                        <label for="description" class="block text-sm font-semibold text-gray-700 mb-2">Description</label>
                        <textarea name="description" id="description" rows="4"
                                  class="block w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#2E86C1]/20 focus:border-[#2E86C1] transition-all duration-200 @error('description') border-red-500 @enderror"
                                  placeholder="Describe the opportunity details...">{{ old('description', $deal->description) }}</textarea>
                        @error('description')
                            <p class="mt-1 text-xs text-red-500 font-medium">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="pt-6 flex items-center justify-end space-x-4 border-t border-gray-50 mt-8">
                    <a href="{{ route('admin.deals.index') }}" class="px-6 py-3 rounded-xl text-sm font-bold text-gray-500 hover:bg-gray-100 transition-all duration-200">
                        Cancel
                    </a>
                    <button type="submit" class="bg-[#2E86C1] hover:bg-[#2874A6] text-white px-10 py-3 rounded-xl text-sm font-black shadow-lg shadow-blue-500/20 transform active:scale-95 transition-all duration-200 flex items-center gap-2">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                        Update Deal
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-admin-layout>
