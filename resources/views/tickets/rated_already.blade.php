<x-guest-layout>
    <div class="max-w-md mx-auto mt-10 bg-white p-6 rounded-lg shadow-lg text-center border-t-4 border-gray-400">
        <h2 class="text-xl font-bold text-gray-800 mb-2">Already Rated</h2>
        <p class="text-gray-600">You have already submitted feedback for this ticket.</p>
        <p class="text-gray-500 text-sm mt-4">Thank you for your support.</p>
        <div class="mt-6">
            <a href="{{ url('/') }}" class="text-blue-500 hover:underline">Return to Home</a>
        </div>
    </div>
</x-guest-layout>