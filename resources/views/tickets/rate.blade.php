<x-guest-layout>
    <div class="max-w-md mx-auto mt-10 bg-white p-6 rounded-lg shadow-lg border-t-4 border-red-600">
        <div class="text-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">How did we do?</h2>
            <p class="text-gray-500 text-sm mt-2">Ticket: {{ $ticket->ticket_id }} - {{ $ticket->title }}</p>
        </div>

        <form method="POST" action="{{ URL::signedRoute('tickets.rate.store', $ticket->id) }}">
            @csrf
            
            <div class="flex justify-center space-x-2 mb-6 flex-row-reverse">
                @foreach(range(5, 1) as $i)
                    <input type="radio" id="star{{ $i }}" name="rating" value="{{ $i }}" class="peer hidden" required />
                    <label for="star{{ $i }}" class="text-3xl text-gray-300 peer-checked:text-yellow-400 hover:text-yellow-400 cursor-pointer transition">★</label>
                @endforeach
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Any additional comments?</label>
                <textarea name="comment" rows="3" class="w-full border-gray-300 rounded-md shadow-sm focus:border-red-500 focus:ring-red-500" placeholder="Agent was helpful..."></textarea>
            </div>

            <button type="submit" class="w-full bg-red-600 text-white font-bold py-2 rounded hover:bg-red-700 transition">
                Submit Feedback
            </button>
        </form>
    </div>
</x-guest-layout>