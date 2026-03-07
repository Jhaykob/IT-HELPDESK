<x-app-layout>
    <div class="max-w-[1920px] mx-auto p-4 h-[calc(100vh-65px)] overflow-hidden">
        
        <div class="mb-4 grid grid-cols-4 gap-4">
            <div class="bg-red-600 text-white p-3 rounded shadow flex justify-between items-center">
                <span class="font-bold uppercase tracking-wider text-xs">Critical / Unassigned</span>
                <span class="text-2xl font-black">{{ $triageTickets->count() }}</span>
            </div>
            <div class="bg-blue-600 text-white p-3 rounded shadow flex justify-between items-center">
                <span class="font-bold uppercase tracking-wider text-xs">Active Field Jobs</span>
                <span class="text-2xl font-black">{{ $activeJobs->count() }}</span>
            </div>
            <div class="bg-gray-800 text-white p-3 rounded shadow flex justify-between items-center">
                <span class="font-bold uppercase tracking-wider text-xs">Agents Online</span>
                <span class="text-2xl font-black">{{ $agents->count() }}</span>
            </div>
             <div class="bg-orange-500 text-white p-3 rounded shadow flex justify-between items-center">
                <span class="font-bold uppercase tracking-wider text-xs">SLA Risks (< 4h)</span>
                <span class="text-2xl font-black">{{ $slaRisks->count() }}</span>
            </div>
        </div>

        <div class="grid grid-cols-12 gap-4 h-full">

            <div class="col-span-4 bg-white rounded-lg shadow-lg flex flex-col h-full border-t-4 border-red-500">
                <div class="p-3 border-b bg-gray-50 flex justify-between items-center">
                    <h2 class="font-bold text-gray-700">INCOMING / TRIAGE</h2>
                    <span class="text-xs bg-red-100 text-red-800 px-2 py-1 rounded-full animate-pulse">Live Feed</span>
                </div>
                <div class="flex-1 overflow-y-auto p-2 space-y-2 bg-gray-100">
                    @forelse($triageTickets as $ticket)
                        <div class="bg-white p-3 rounded border-l-4 {{ $ticket->priority === 'high' ? 'border-red-500' : 'border-yellow-400' }} shadow-sm hover:shadow-md transition cursor-pointer relative group">
                            <div class="flex justify-between items-start">
                                <div>
                                    <span class="text-xs font-mono text-gray-500">{{ $ticket->ticket_id }}</span>
                                    <h3 class="font-bold text-gray-800 text-sm leading-tight">{{ $ticket->title }}</h3>
                                    <div class="text-xs text-gray-500 mt-1 truncate w-64">{{ Str::limit($ticket->message, 60) }}</div>
                                </div>
                                <div class="text-right">
                                    <span class="text-xs font-bold text-gray-400">{{ $ticket->created_at->diffForHumans(null, true) }}</span>
                                </div>
                            </div>
                            
                            <div class="absolute inset-0 bg-white/90 hidden group-hover:flex items-center justify-center space-x-2">
                                <form method="POST" action="{{ route('tickets.claim', $ticket->id) }}">
                                    @csrf
                                    <button class="bg-blue-600 text-white px-3 py-1 rounded text-xs font-bold hover:bg-blue-700">CLAIM</button>
                                </form>
                                <a href="{{ route('tickets.show', $ticket->id) }}" class="bg-gray-600 text-white px-3 py-1 rounded text-xs font-bold hover:bg-gray-700">VIEW</a>
                            </div>
                        </div>
                    @empty
                        <div class="text-center text-gray-400 mt-10">No urgent tickets pending. Good job!</div>
                    @endforelse
                </div>
            </div>

            <div class="col-span-5 bg-white rounded-lg shadow-lg flex flex-col h-full border-t-4 border-blue-500">
                <div class="p-3 border-b bg-gray-50">
                    <h2 class="font-bold text-gray-700">FIELD OPERATIONS</h2>
                </div>
                <div class="flex-1 overflow-y-auto p-2 space-y-3 bg-slate-50">
                    @forelse($activeJobs as $job)
                        <div class="bg-white rounded border border-gray-200 p-3 shadow-sm">
                            <div class="flex justify-between">
                                <span class="text-xs font-bold text-blue-600 uppercase tracking-wide">{{ $job->status }}</span>
                                <span class="text-xs text-gray-400">{{ $job->location }}</span>
                            </div>
                            <div class="mt-1">
                                <h4 class="font-bold text-gray-800">{{ $job->title }}</h4>
                                <p class="text-xs text-gray-500">{{ $job->device_name }}</p>
                            </div>
                            <div class="mt-3 flex items-center justify-between border-t pt-2">
                                <div class="flex items-center space-x-2">
                                    <div class="h-6 w-6 rounded-full bg-blue-100 flex items-center justify-center text-xs font-bold text-blue-700">
                                        {{ substr($job->technician->name, 0, 1) }}
                                    </div>
                                    <span class="text-xs font-medium text-gray-700">{{ $job->technician->name }}</span>
                                </div>
                                <a href="{{ route('admin.job-cards.show', $job->id) }}" class="text-xs text-blue-500 hover:underline">Track Job &rarr;</a>
                            </div>
                        </div>
                    @empty
                        <div class="text-center text-gray-400 mt-10">No active field work.</div>
                    @endforelse
                </div>
            </div>

            <div class="col-span-3 flex flex-col space-y-4 h-full">
                
                <div class="bg-white rounded-lg shadow border-t-4 border-orange-500 flex-1 overflow-hidden flex flex-col">
                    <div class="p-2 border-b bg-orange-50">
                        <h2 class="font-bold text-orange-800 text-xs">SLA RISKS (Next 4h)</h2>
                    </div>
                    <div class="overflow-y-auto p-2 space-y-1">
                        @foreach($slaRisks as $risk)
                            <div class="bg-orange-50 p-2 rounded border border-orange-100 flex justify-between items-center">
                                <span class="text-xs font-medium text-gray-700">{{ $risk->ticket_id }}</span>
                                <span class="text-xs font-bold text-red-600">{{ $risk->sla_due_at->diffForHumans() }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow border-t-4 border-gray-600 flex-1 overflow-hidden flex flex-col">
                    <div class="p-2 border-b bg-gray-50">
                        <h2 class="font-bold text-gray-700 text-xs">AGENT AVAILABILITY</h2>
                    </div>
                    <div class="overflow-y-auto p-2">
                        <table class="w-full text-xs text-left">
                            <thead>
                                <tr class="text-gray-400 border-b">
                                    <th class="pb-1">Agent</th>
                                    <th class="pb-1 text-right">Load</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y">
                                @foreach($agents as $agent)
                                    <tr class="py-2">
                                        <td class="py-2 flex items-center space-x-2">
                                            <span class="h-2 w-2 rounded-full {{ $agent->active_ticket_count < 3 ? 'bg-green-500' : ($agent->active_ticket_count < 6 ? 'bg-yellow-400' : 'bg-red-500') }}"></span>
                                            <span class="font-medium text-gray-700">{{ $agent->name }}</span>
                                        </td>
                                        <td class="text-right font-bold {{ $agent->active_ticket_count == 0 ? 'text-green-600' : 'text-gray-600' }}">
                                            {{ $agent->active_ticket_count }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>