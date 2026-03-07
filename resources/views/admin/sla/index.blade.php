<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('SLA Policies') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-bold mb-4">Response Time Targets</h3>
                <p class="text-gray-600 mb-6 text-sm">Define how many hours your team has to resolve tickets based on priority.</p>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach($policies as $policy)
                        <div class="border rounded-lg p-6 
                            {{ $policy->priority === 'high' ? 'border-red-200 bg-red-50' : '' }}
                            {{ $policy->priority === 'medium' ? 'border-yellow-200 bg-yellow-50' : '' }}
                            {{ $policy->priority === 'low' ? 'border-green-200 bg-green-50' : '' }}
                        ">
                            <h4 class="font-bold uppercase text-gray-700 mb-2">{{ $policy->priority }} Priority</h4>
                            
                            <form action="{{ route('admin.sla-policies.update', $policy) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                
                                <div class="flex items-center gap-2">
                                    <input type="number" name="response_time_in_hours" value="{{ $policy->response_time_in_hours }}" 
                                           class="w-24 rounded-md border-gray-300 shadow-sm text-center" min="1">
                                    <span class="text-sm font-bold text-gray-500">Hours</span>
                                </div>

                                <button type="submit" class="mt-4 w-full bg-gray-800 text-white py-2 rounded text-sm hover:bg-gray-700 transition">
                                    Save
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>

            </div>
        </div>
    </div>
</x-app-layout>