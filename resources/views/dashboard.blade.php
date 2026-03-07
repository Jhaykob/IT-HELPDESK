<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="mb-8">
                <h3 class="text-2xl font-bold text-gray-900">Welcome back, {{ Auth::user()->name }}!</h3>
                <p class="text-gray-600">Here is what's happening with your support tickets.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-blue-500">
                    <div class="text-gray-500 text-sm uppercase font-bold tracking-wider">Total Tickets</div>
                    <div class="text-3xl font-extrabold text-gray-900 mt-2">{{ $totalTickets }}</div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-yellow-400">
                    <div class="text-gray-500 text-sm uppercase font-bold tracking-wider">Open / Pending</div>
                    <div class="text-3xl font-extrabold text-yellow-600 mt-2">{{ $openTickets }}</div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-green-500">
                    <div class="text-gray-500 text-sm uppercase font-bold tracking-wider">Resolved</div>
                    <div class="text-3xl font-extrabold text-green-600 mt-2">{{ $resolvedTickets }}</div>
                </div>

            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 flex justify-between items-center">
                    <div>
                        <h4 class="text-lg font-bold">Need Help?</h4>
                        <p class="text-gray-600">Create a new ticket and we will get back to you.</p>
                    </div>
                    <a href="{{ route('tickets.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg transition shadow-lg">
                        Open New Ticket &rarr;
                    </a>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>