<x-admin-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:justify-between md:items-center w-full gap-4">
            <div class="flex items-center space-x-3">
                <a href="{{ route('admin.deals.index') }}" class="text-gray-400 hover:text-[#2E86C1] transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                </a>
                <h1 class="text-2xl font-bold text-gray-900">{{ $deal->title }}</h1>
            </div>
            <div class="flex space-x-3">
                <a href="{{ route('admin.deals.edit', $deal) }}" class="bg-white border border-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-50 transition-colors shadow-sm flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    Edit
                </a>
                <form action="{{ route('admin.deals.destroy', $deal) }}" method="POST" onsubmit="return confirm('Delete this deal?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-white border border-red-100 text-red-600 px-4 py-2 rounded-lg text-sm font-medium hover:bg-red-50 transition-colors shadow-sm flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                        Delete
                    </button>
                </form>
            </div>
        </div>
    </x-slot>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Deal Info -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-6 border-b border-gray-50 flex justify-between items-center">
                    <h3 class="text-lg font-bold text-gray-900">Opportunity Overview</h3>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold uppercase
                        @if($deal->status === 'won') bg-green-100 text-green-800 
                        @elseif($deal->status === 'lost') bg-red-100 text-red-800
                        @elseif($deal->status === 'in_progress') bg-amber-100 text-amber-800
                        @else bg-blue-100 text-blue-800 @endif">
                        {{ str_replace('_', ' ', $deal->status) }}
                    </span>
                </div>
                <div class="p-8">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                        <div>
                            <label class="text-xs font-bold text-gray-400 uppercase tracking-wider">Deal Value</label>
                            <p class="text-3xl font-black text-[#1C2833] mt-1">${{ number_format($deal->price, 2) }}</p>
                        </div>
                        <div>
                            <label class="text-xs font-bold text-gray-400 uppercase tracking-wider">Expected Close Date</label>
                            <p class="text-xl font-bold text-gray-700 mt-1">
                                {{ $deal->expected_close_date ? $deal->expected_close_date->format('F d, Y') : 'Not scheduled' }}
                            </p>
                        </div>
                        <div>
                            <label class="text-xs font-bold text-gray-400 uppercase tracking-wider">Assigned Manager</label>
                            <div class="flex items-center mt-2">
                                <div class="h-8 w-8 rounded-full bg-gray-100 flex items-center justify-center text-gray-600 font-bold text-xs border border-gray-200">
                                    {{ strtoupper(substr($deal->user->name, 0, 1)) }}
                                </div>
                                <span class="ml-2 text-sm font-medium text-gray-900">{{ $deal->user->name }}</span>
                            </div>
                        </div>
                    </div>
                    
                    <div>
                        <label class="text-xs font-bold text-gray-400 uppercase tracking-wider">Description</label>
                        <div class="mt-2 text-gray-600 leading-relaxed bg-gray-50 rounded-xl p-4 border border-gray-100">
                            {{ $deal->description ?: 'No description provided for this deal.' }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Interactions for this Deal -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-50 bg-gray-50/50 flex justify-between items-center">
                    <h3 class="text-lg font-bold text-gray-900">Interaction History</h3>
                </div>
                <div class="p-6">
                    <div class="space-y-6">
                        @forelse($deal->interactions as $interaction)
                            <div class="flex items-start space-x-4">
                                <div class="h-8 w-8 rounded-full flex items-center justify-center 
                                    @if($interaction->type === 'call') bg-blue-500 @elseif($interaction->type === 'email') bg-green-500 @else bg-amber-500 @endif text-white flex-shrink-0">
                                    @if($interaction->type === 'call')
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" /></svg>
                                    @elseif($interaction->type === 'email')
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                                    @else
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                                    @endif
                                </div>
                                <div class="flex-grow">
                                    <div class="flex justify-between items-center mb-1">
                                        <span class="text-sm font-bold text-gray-900 uppercase">{{ $interaction->type }}</span>
                                        <span class="text-xs text-gray-400 font-medium">{{ $interaction->interaction_date ? $interaction->interaction_date->diffForHumans() : 'N/A' }}</span>
                                    </div>
                                    <p class="text-sm text-gray-600">{{ $interaction->description }}</p>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-6">
                                <p class="text-gray-400 text-sm italic">No interactions recorded for this deal.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- Client Sidebar -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden sticky top-6">
                <div class="p-6 bg-gray-50 border-b border-gray-100">
                    <h3 class="text-sm font-black text-gray-400 uppercase tracking-widest">Client Details</h3>
                </div>
                <div class="p-6">
                    <div class="flex items-center space-x-4 mb-6">
                        <div class="h-12 w-12 rounded-xl bg-[#2E86C1] flex items-center justify-center text-white font-bold text-xl shadow-lg shadow-blue-500/20">
                            {{ strtoupper(substr($deal->client->name, 0, 1)) }}
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900">{{ $deal->client->name }}</h4>
                            <p class="text-xs text-gray-500">{{ $deal->client->company ?: 'Individual Client' }}</p>
                        </div>
                    </div>
                    
                    <div class="space-y-4">
                        <div class="flex items-center text-sm text-gray-600">
                            <svg class="h-4 w-4 mr-3 text-[#2E86C1]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                            {{ $deal->client->email ?: 'No email' }}
                        </div>
                        <div class="flex items-center text-sm text-gray-600">
                            <svg class="h-4 w-4 mr-3 text-[#2E86C1]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" /></svg>
                            {{ $deal->client->phone ?: 'No phone' }}
                        </div>
                    </div>

                    <a href="{{ route('admin.clients.show', $deal->client) }}" class="mt-8 block w-full text-center py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-bold rounded-xl transition-colors">
                        View Client Profile
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
