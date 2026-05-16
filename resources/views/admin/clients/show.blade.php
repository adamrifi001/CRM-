<x-admin-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:justify-between md:items-center w-full gap-4">
            <div class="flex items-center space-x-3">
                <a href="{{ route('admin.clients.index') }}" class="text-gray-400 hover:text-[#2E86C1] transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                </a>
                <h1 class="text-2xl font-bold text-gray-900">{{ $client->name }}</h1>
            </div>
            <div class="flex space-x-3">
                <!-- Delete action moved to bottom to match previous request, or can be here. 
                     The user said 'same as employee side' which has it here. 
                     But earlier they said 'put it somewhere under everything'. 
                     I will follow the 'under everything' rule from the last specific instruction about the button. -->
            </div>
        </div>
    </x-slot>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Left Column: Client Info -->
        <div class="lg:col-span-1 space-y-6">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-6 bg-[#1E3A5F] text-white">
                    <div class="flex items-center space-x-4">
                        <div class="h-16 w-16 rounded-2xl bg-white/10 backdrop-blur-sm flex items-center justify-center text-white font-bold text-2xl border border-white/20">
                            {{ strtoupper(substr($client->name, 0, 1)) }}
                        </div>
                        <div>
                            <h2 class="text-xl font-bold">{{ $client->name }}</h2>
                            <p class="text-blue-200 text-sm">{{ $client->company ?: 'Individual Client' }}</p>
                        </div>
                    </div>
                </div>
                <div class="p-6 space-y-6">
                    <div>
                        <label class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Email Address</label>
                        <div class="mt-1 flex items-center text-gray-700">
                            <svg class="h-4 w-4 mr-2 text-[#2E86C1]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            {{ $client->email ?: 'Not provided' }}
                        </div>
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Phone Number</label>
                        <div class="mt-1 flex items-center text-gray-700">
                            <svg class="h-4 w-4 mr-2 text-[#2E86C1]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                            {{ $client->phone ?: 'Not provided' }}
                        </div>
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Company</label>
                        <div class="mt-1 flex items-center text-gray-700">
                            <svg class="h-4 w-4 mr-2 text-[#2E86C1]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                            {{ $client->company ?: 'Individual' }}
                        </div>
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Address</label>
                        <div class="mt-1 flex items-start text-gray-700">
                            <svg class="h-4 w-4 mr-2 mt-1 text-[#2E86C1]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span class="text-sm leading-relaxed">{{ $client->address ?: 'No address specified' }}</span>
                        </div>
                    </div>
                    <div class="pt-4 border-t border-gray-50">
                        <label class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Managed By</label>
                        <div class="mt-1 flex items-center text-gray-700">
                            <div class="h-6 w-6 rounded-full bg-blue-50 flex items-center justify-center text-blue-600 text-[10px] font-bold mr-2">
                                {{ strtoupper(substr($client->user->name, 0, 1)) }}
                            </div>
                            <span class="text-sm font-bold">{{ $client->user->name }}</span>
                        </div>
                    </div>
                </div>
                <div class="p-6 bg-gray-50 border-t border-gray-100">
                    <p class="text-xs text-gray-400">Added on {{ $client->created_at->format('M d, Y') }}</p>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="grid grid-cols-2 gap-4">
                <div class="bg-white p-4 rounded-2xl border border-gray-100 shadow-sm">
                    <p class="text-xs font-bold text-gray-400 uppercase">Total Deals</p>
                    <p class="text-2xl font-black text-gray-900 mt-1">{{ $client->deals->count() }}</p>
                </div>
                <div class="bg-white p-4 rounded-2xl border border-gray-100 shadow-sm">
                    <p class="text-xs font-bold text-gray-400 uppercase">Interactions</p>
                    <p class="text-2xl font-black text-gray-900 mt-1">{{ $client->interactions->count() }}</p>
                </div>
            </div>
        </div>

        <!-- Right Column: Deals & Interactions -->
        <div class="lg:col-span-2 space-y-8">
            <!-- Deals Section -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-50 flex justify-between items-center bg-gray-50/50">
                    <h3 class="text-lg font-bold text-gray-900 flex items-center">
                        <svg class="h-5 w-5 mr-2 text-[#1ABC9C]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path d="M12 8c-1.657 0-3 1.343-3 3s1.343 3 3 3 3-1.343 3-3-1.343-3-3-3z" />
                            <path d="M12 2C6.477 2 2 6.477 2 12s4.477 10 10 10 10-4.477 10-10S17.523 2 12 2z" />
                        </svg>
                        Deals
                    </h3>
                    <a href="{{ route('admin.deals.index', ['search' => $client->name]) }}" class="text-xs font-bold text-[#2E86C1] hover:underline uppercase tracking-wider">View All Deals</a>
                </div>
                <div class="divide-y divide-gray-50">
                    @forelse($client->deals as $deal)
                        <div class="p-6 hover:bg-gray-50/50 transition-colors">
                            <div class="flex justify-between items-start mb-2">
                                <div>
                                    <h4 class="font-bold text-gray-900">{{ $deal->title }}</h4>
                                    <p class="text-sm text-gray-500 mt-1">{{ Str::limit($deal->description, 100) }}</p>
                                </div>
                                <div class="text-right">
                                    <div class="text-lg font-black text-gray-900">${{ number_format($deal->price, 2) }}</div>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium mt-1
                                        @if($deal->status === 'won') bg-green-100 text-green-800 
                                        @elseif($deal->status === 'lost') bg-red-100 text-red-800
                                        @else bg-blue-100 text-blue-800 @endif uppercase">
                                        {{ $deal->status }}
                                    </span>
                                </div>
                            </div>
                            <div class="flex items-center text-xs text-gray-400 mt-4">
                                <svg class="h-4 w-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                Expected Close: {{ $deal->expected_close_date ? $deal->expected_close_date->format('M d, Y') : 'N/A' }}
                            </div>
                        </div>
                    @empty
                        <div class="p-12 text-center">
                            <p class="text-gray-400 text-sm">No deals registered for this client.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Interactions Section -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-50 flex justify-between items-center bg-gray-50/50">
                    <h3 class="text-lg font-bold text-gray-900 flex items-center">
                        <svg class="h-5 w-5 mr-2 text-[#F39C12]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                        </svg>
                        Recent Interactions
                    </h3>
                    <a href="{{ route('admin.interactions.index', ['search' => $client->name]) }}" class="text-xs font-bold text-[#2E86C1] hover:underline uppercase tracking-wider">All Activity</a>
                </div>
                <div class="p-6">
                    <div class="relative">
                        <div class="absolute left-4 top-0 bottom-0 w-0.5 bg-gray-100"></div>
                        <div class="space-y-8 relative">
                            @forelse($client->interactions as $interaction)
                                <div class="flex items-start space-x-4">
                                    <div class="z-10 h-8 w-8 rounded-full flex items-center justify-center ring-4 ring-white
                                        @if($interaction->type === 'call') bg-blue-500 @elseif($interaction->type === 'email') bg-green-500 @elseif($interaction->type === 'meeting') bg-amber-500 @else bg-purple-500 @endif text-white">
                                        @if($interaction->type === 'call')
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" /></svg>
                                        @elseif($interaction->type === 'email')
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                                        @elseif($interaction->type === 'meeting')
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                                        @else
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" /></svg>
                                        @endif
                                    </div>
                                    <div class="flex-1">
                                        <div class="bg-gray-50 rounded-xl p-4 border border-gray-100">
                                            <div class="flex justify-between items-center mb-1">
                                                <span class="text-sm font-bold text-gray-900 uppercase">{{ $interaction->type }}</span>
                                                <span class="text-xs text-gray-400 font-medium">{{ $interaction->interaction_date ? $interaction->interaction_date->diffForHumans() : 'N/A' }}</span>
                                            </div>
                                            <p class="text-sm text-gray-600 leading-relaxed">{{ $interaction->description }}</p>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-6">
                                    <p class="text-gray-400 text-sm">No interactions recorded yet.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <!-- Simple Delete Action (Kept from previous instruction) -->
            <div class="mt-8 flex justify-center">
                <form action="{{ route('admin.clients.destroy', $client) }}" method="POST" onsubmit="return confirm('Delete this client permanently?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-red-500 hover:text-red-700 text-sm font-bold flex items-center gap-2 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                        Delete Client Permanently
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-admin-layout>
