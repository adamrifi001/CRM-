<x-admin-layout>
    <x-slot name="header">System-wide Interactions</x-slot>

    <div class="space-y-6">
        <!-- Search and Filter -->
        <div class="bg-white rounded-xl shadow-sm p-4 border border-gray-100">
            <div class="flex flex-col lg:flex-row gap-4 items-center">
                <form action="{{ route('admin.interactions.index') }}" method="GET" class="flex flex-col md:flex-row gap-4 flex-grow w-full lg:w-auto items-center">
                    <div class="flex-grow relative w-full">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by client, employee or deal..." 
                               class="block w-full pl-10 pr-3 py-2 border border-gray-200 rounded-lg focus:ring-[#2E86C1] focus:border-[#2E86C1] text-sm transition-all duration-200">
                    </div>
                <div class="w-full lg:w-48">
                    <select name="type" class="block w-full py-2 border border-gray-200 rounded-lg focus:ring-[#2E86C1] focus:border-[#2E86C1] text-sm" onchange="this.form.submit()">
                        <option value="">All Types</option>
                        <option value="call" {{ request('type') == 'call' ? 'selected' : '' }}>Call</option>
                        <option value="email" {{ request('type') == 'email' ? 'selected' : '' }}>Email</option>
                        <option value="meeting" {{ request('type') == 'meeting' ? 'selected' : '' }}>Meeting</option>
                        <option value="other" {{ request('type') == 'other' ? 'selected' : '' }}>Other</option>
                    </select>
                </div>
                <div class="flex gap-2 w-full lg:w-auto">
                    <button type="submit" class="flex-1 lg:flex-none bg-gray-800 text-white px-6 py-2 rounded-lg text-sm font-medium hover:bg-gray-900 transition-all duration-200 shadow-sm">
                        Filter
                    </button>
                    @if(request()->anyFilled(['search', 'type']))
                        <a href="{{ route('admin.interactions.index') }}" class="flex-1 lg:flex-none bg-gray-100 text-gray-600 px-6 py-2 rounded-lg text-sm font-medium hover:bg-gray-200 transition-all duration-200 flex items-center justify-center whitespace-nowrap">
                            Clear
                        </a>
                    @endif
                </div>
            </form>

            <div class="h-px w-full lg:h-8 lg:w-px bg-gray-100 hidden lg:block"></div>

            <a href="{{ route('admin.interactions.create') }}" class="w-full lg:w-auto bg-[#2E86C1] hover:bg-[#2874A6] text-white px-6 py-2 rounded-lg text-sm font-bold transition-colors duration-200 flex items-center justify-center shadow-md shadow-blue-500/10 whitespace-nowrap">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Log Interaction
            </a>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-gray-100">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-100">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Date</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Employee</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Client</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Deal</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Type</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Summary</th>
                            <th class="px-6 py-4 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($interactions as $interaction)
                            <tr class="hover:bg-gray-50/50 transition-colors duration-150">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                    {{ $interaction->interaction_date->format('M d, Y') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="h-8 w-8 rounded-full bg-gray-100 flex items-center justify-center text-gray-600 font-bold text-xs border border-gray-200">
                                            {{ strtoupper(substr($interaction->user->name, 0, 1)) }}
                                        </div>
                                        <span class="ml-2 text-sm font-medium text-gray-900">{{ $interaction->user->name }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <a href="{{ route('admin.clients.show', $interaction->client) }}" class="group block">
                                        <div class="text-sm font-bold text-gray-900 group-hover:text-[#2E86C1] transition-colors">{{ $interaction->client->name }}</div>
                                    </a>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($interaction->deal)
                                        <a href="{{ route('admin.deals.show', $interaction->deal) }}" class="text-[10px] font-bold text-blue-600 bg-blue-50 px-2.5 py-1 rounded-lg hover:bg-blue-100 transition-colors">
                                            {{ Str::limit($interaction->deal->title, 25) }}
                                        </a>
                                    @else
                                        <span class="text-[10px] font-bold text-gray-400 bg-gray-50 px-2.5 py-1 rounded-lg">General</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold border uppercase
                                        @if($interaction->type === 'call') bg-blue-100 text-blue-700 border-blue-200 
                                        @elseif($interaction->type === 'email') bg-green-100 text-green-700 border-green-200 
                                        @elseif($interaction->type === 'meeting') bg-amber-100 text-amber-700 border-amber-200 
                                        @else bg-purple-100 text-purple-700 border-purple-200 @endif">
                                        {{ $interaction->type }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600 leading-relaxed">
                                    {{ $interaction->description }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <div class="flex justify-end space-x-2">
                                        <a href="{{ route('admin.interactions.edit', $interaction) }}" class="p-2 text-amber-600 hover:bg-amber-50 rounded-lg transition-colors" title="Edit Record">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </a>
                                        <form action="{{ route('admin.interactions.destroy', $interaction) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this interaction record?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors" title="Delete Record">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center text-gray-500 italic">
                                    No interactions recorded in the system.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($interactions->hasPages())
                <div class="px-6 py-4 bg-gray-50 border-t border-gray-100">
                    {{ $interactions->links() }}
                </div>
            @endif
        </div>
    </div>
</x-admin-layout>
