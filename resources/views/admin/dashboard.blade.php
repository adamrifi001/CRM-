<x-admin-layout>
    <x-slot name="header">Dashboard</x-slot>

    <div class="space-y-6">
        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4">
            <div class="bg-white rounded-lg shadow-sm p-5 border-l-4 border-[#2E86C1]">
                <p class="text-xs font-medium text-[#7F8C8D] uppercase tracking-wider">Total Employees</p>
                <p class="text-2xl font-bold text-[#1C2833] mt-1">{{ $stats['total_employees'] }}</p>
            </div>
            <div class="bg-white rounded-lg shadow-sm p-5 border-l-4 border-[#5D8AA8]">
                <p class="text-xs font-medium text-[#7F8C8D] uppercase tracking-wider">Total Clients</p>
                <p class="text-2xl font-bold text-[#1C2833] mt-1">{{ $stats['total_clients'] }}</p>
            </div>
            <div class="bg-white rounded-lg shadow-sm p-5 border-l-4 border-[#1E3A5F]">
                <p class="text-xs font-medium text-[#7F8C8D] uppercase tracking-wider">Total Deals</p>
                <p class="text-2xl font-bold text-[#1C2833] mt-1">{{ $stats['total_deals'] }}</p>
            </div>
            <div class="bg-white rounded-lg shadow-sm p-5 border-l-4 border-[#1ABC9C]">
                <p class="text-xs font-medium text-[#7F8C8D] uppercase tracking-wider">Deals Won</p>
                <p class="text-2xl font-bold text-[#1C2833] mt-1">{{ $stats['deals_won'] }}</p>
            </div>
            <div class="bg-white rounded-lg shadow-sm p-5 border-l-4 border-[#E74C3C]">
                <p class="text-xs font-medium text-[#7F8C8D] uppercase tracking-wider">Deals Lost</p>
                <p class="text-2xl font-bold text-[#1C2833] mt-1">{{ $stats['deals_lost'] }}</p>
            </div>
            <div class="bg-white rounded-lg shadow-sm p-5 border-l-4 border-[#F39C12]">
                <p class="text-xs font-medium text-[#7F8C8D] uppercase tracking-wider">Total Interactions</p>
                <p class="text-2xl font-bold text-[#1C2833] mt-1">{{ $stats['total_interactions'] }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Recent Activity -->
            <div class="bg-white rounded-lg shadow-sm overflow-hidden border border-gray-100">
                <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/30">
                    <h2 class="text-lg font-bold text-gray-900">Recent System Activity</h2>
                    <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Latest 5 Logs</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-100">
                        <thead class="bg-gray-50/50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Employee</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Client</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Type</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-50">
                            @forelse($recent_interactions as $interaction)
                                <tr class="hover:bg-gray-50/50 transition-colors">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900">{{ $interaction->user->name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $interaction->client->name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2.5 py-0.5 inline-flex text-[10px] font-bold rounded-full uppercase
                                            @if($interaction->type === 'call') bg-blue-100 text-blue-700 
                                            @elseif($interaction->type === 'email') bg-green-100 text-green-700 
                                            @elseif($interaction->type === 'meeting') bg-amber-100 text-amber-700 
                                            @else bg-purple-100 text-purple-700 @endif">
                                            {{ $interaction->type }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-6 py-12 text-center text-sm text-gray-500 italic">No activity recorded yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Admin Quick Actions -->
            <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-100">
                <h2 class="text-lg font-bold text-gray-900 mb-6">System Management</h2>
                <div class="grid grid-cols-1 gap-4">
                    <a href="{{ route('admin.employees.create') }}" class="flex items-center p-4 rounded-xl border border-gray-50 hover:bg-gray-50 hover:border-blue-100 transition-all duration-200 group">
                        <div class="h-12 w-12 rounded-xl bg-blue-50 flex items-center justify-center text-blue-600 group-hover:bg-blue-600 group-hover:text-white transition-all">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" /></svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-bold text-gray-900">Add New Employee</p>
                            <p class="text-xs text-gray-500">Expand your sales and management team</p>
                        </div>
                    </a>
                    
                    <a href="{{ route('admin.deals.create') }}" class="flex items-center p-4 rounded-xl border border-gray-50 hover:bg-gray-50 hover:border-green-100 transition-all duration-200 group">
                        <div class="h-12 w-12 rounded-xl bg-green-50 flex items-center justify-center text-green-600 group-hover:bg-green-600 group-hover:text-white transition-all">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 1.343-3 3s1.343 3 3 3 3-1.343 3-3-1.343-3-3-3z" /></svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-bold text-gray-900">Initialize System Deal</p>
                            <p class="text-xs text-gray-500">Create and assign a new business opportunity</p>
                        </div>
                    </a>

                    <a href="{{ route('admin.clients.create') }}" class="flex items-center p-4 rounded-xl border border-gray-50 hover:bg-gray-50 hover:border-purple-100 transition-all duration-200 group">
                        <div class="h-12 w-12 rounded-xl bg-purple-50 flex items-center justify-center text-purple-600 group-hover:bg-purple-600 group-hover:text-white transition-all">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-bold text-gray-900">Register Global Client</p>
                            <p class="text-xs text-gray-500">Add a client and assign them to an employee</p>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
