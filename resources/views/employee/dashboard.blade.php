<x-employee-layout>
    <x-slot name="header">Dashboard</x-slot>

    <div class="space-y-6">
        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-4">
            <div class="bg-white rounded-xl shadow-sm p-5 border-l-4 border-[#2E86C1]">
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Total Clients</p>
                <p class="text-2xl font-black text-gray-900 mt-1">{{ $stats['total_clients'] }}</p>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-5 border-l-4 border-[#1E3A5F]">
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Total Deals</p>
                <p class="text-2xl font-black text-gray-900 mt-1">{{ $stats['total_deals'] }}</p>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-5 border-l-4 border-[#1ABC9C]">
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Deals Won</p>
                <p class="text-2xl font-black text-gray-900 mt-1">{{ $stats['deals_won'] }}</p>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-5 border-l-4 border-[#E74C3C]">
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Deals Lost</p>
                <p class="text-2xl font-black text-gray-900 mt-1">{{ $stats['deals_lost'] }}</p>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-5 border-l-4 border-[#F39C12]">
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Total Interactions</p>
                <p class="text-2xl font-black text-gray-900 mt-1">{{ $stats['total_interactions'] }}</p>
            </div>
        </div>

        <!-- Recent Activity & Deals Summary -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Recent Activity -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-50 bg-gray-50/50 flex justify-between items-center">
                    <h2 class="text-lg font-bold text-gray-900">Recent Activity</h2>
                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div class="p-0">
                    <div class="divide-y divide-gray-50">
                        @forelse($recentInteractions as $interaction)
                            <div class="p-4 hover:bg-gray-50/50 transition-colors">
                                <div class="flex items-center space-x-3">
                                    <div class="h-8 w-8 rounded-lg flex items-center justify-center 
                                        @if($interaction->type === 'call') bg-blue-100 text-blue-600 
                                        @elseif($interaction->type === 'email') bg-green-100 text-green-600 
                                        @elseif($interaction->type === 'meeting') bg-amber-100 text-amber-600 
                                        @else bg-purple-100 text-purple-600 @endif">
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
                                    <div class="flex-grow min-w-0">
                                        <a href="{{ $interaction->client ? route('employee.clients.show', $interaction->client) : '#' }}" class="group">
                                            <p class="text-sm font-bold text-gray-900 truncate group-hover:text-[#2E86C1] transition-colors">
                                                {{ ucfirst($interaction->type) }} with {{ $interaction->client->name ?? 'Unknown Client' }}
                                            </p>
                                        </a>
                                        <p class="text-xs text-gray-500 truncate">{{ $interaction->description ?? 'No description' }}</p>
                                    </div>
                                    <div class="text-right flex-shrink-0">
                                        <p class="text-[10px] font-bold text-gray-400 uppercase">
                                            {{ $interaction->interaction_date ? $interaction->interaction_date->format('M d') : 'N/A' }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="p-8 text-center">
                                <p class="text-gray-400 text-sm italic">No recent interactions recorded.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Quick Links / Next Steps -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h2 class="text-lg font-bold text-gray-900 mb-4">Quick Actions</h2>
                <div class="grid grid-cols-1 gap-3">
                    <a href="{{ route('employee.clients.create') }}" class="flex items-center p-4 rounded-xl border border-gray-50 hover:bg-gray-50 hover:border-gray-100 transition-all duration-200 group">
                        <div class="h-10 w-10 rounded-full bg-blue-50 flex items-center justify-center text-blue-600 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" /></svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-bold text-gray-900">Add New Client</p>
                            <p class="text-xs text-gray-500">Register a new lead in the system</p>
                        </div>
                    </a>
                    <a href="{{ route('employee.deals.create') }}" class="flex items-center p-4 rounded-xl border border-gray-50 hover:bg-gray-50 hover:border-gray-100 transition-all duration-200 group">
                        <div class="h-10 w-10 rounded-full bg-green-50 flex items-center justify-center text-green-600 group-hover:bg-green-600 group-hover:text-white transition-colors">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 8c-1.657 0-3 1.343-3 3s1.343 3 3 3 3-1.343 3-3-1.343-3-3-3z" /></svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-bold text-gray-900">Create New Deal</p>
                            <p class="text-xs text-gray-500">Log a potential business opportunity</p>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-employee-layout>
