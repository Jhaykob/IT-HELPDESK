<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Command Center') }}
        </h2>
        <div class="mb-6 flex justify-end">
            <a href="{{ route('admin.settings.index') }}" class="bg-gray-800 text-white px-4 py-2 rounded-md hover:bg-gray-700 shadow flex items-center gap-2">
                <span>⚙️</span> Admin Settings
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">

                <div class="bg-red-50 overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-red-500">
                    <div class="text-red-500 text-xs uppercase font-bold tracking-wider">Urgent Attention</div>
                    <div class="text-3xl font-extrabold text-red-700 mt-2">{{ $urgentTickets }}</div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-yellow-400">
                    <div class="text-gray-500 text-xs uppercase font-bold tracking-wider">Open Queue</div>
                    <div class="text-3xl font-extrabold text-gray-900 mt-2">{{ $openTickets }}</div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-green-500">
                    <div class="text-gray-500 text-xs uppercase font-bold tracking-wider">Resolved</div>
                    <div class="text-3xl font-extrabold text-gray-900 mt-2">{{ $resolvedTickets }}</div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-blue-500">
                    <div class="text-gray-500 text-xs uppercase font-bold tracking-wider">Total Volume</div>
                    <div class="text-3xl font-extrabold text-gray-900 mt-2">{{ $totalTickets }}</div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <div class="bg-white shadow-sm sm:rounded-lg p-6 md:col-span-1">
                    <h3 class="text-gray-500 text-sm font-bold uppercase mb-4">Tickets by Category</h3>
                    <canvas id="categoryChart"></canvas>
                </div>

                <div class="bg-white shadow-sm sm:rounded-lg p-6 md:col-span-2">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-gray-500 text-sm font-bold uppercase">Latest Activity</h3>
                        <a href="{{ route('tickets.index') }}" class="text-xs text-blue-600 hover:underline">View All &rarr;</a>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500">
                            <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3">Subject</th>
                                    <th class="px-4 py-3">User</th>
                                    <th class="px-4 py-3">Status</th>
                                    <th class="px-4 py-3 text-right">Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($latestTickets as $ticket)
                                <tr class="border-b hover:bg-gray-50 cursor-pointer" onclick="window.location='{{ route('tickets.show', $ticket) }}'">
                                    <td class="px-4 py-3 font-medium text-gray-900">{{ Str::limit($ticket->title, 30) }}</td>
                                    <td class="px-4 py-3">{{ $ticket->user->name }}</td>
                                    <td class="px-4 py-3">
                                        <span class="px-2 py-1 rounded-full text-xs font-bold
                                            {{ $ticket->priority == 'high' ? 'bg-red-100 text-red-800' : 'bg-gray-100 text-gray-800' }}">
                                            {{ ucfirst($ticket->priority) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-right">{{ $ticket->created_at->diffForHumans() }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('categoryChart');

        // Prepare Data from Laravel
        const labels = {!! json_encode($ticketsByCategory->keys()) !!};
        const data = {!! json_encode($ticketsByCategory->values()) !!};

        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: labels,
                datasets: [{
                    label: '# of Tickets',
                    data: data,
                    backgroundColor: [
                        '#3b82f6', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6'
                    ],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                    }
                }
            }
        });
    </script>
</x-app-layout>
