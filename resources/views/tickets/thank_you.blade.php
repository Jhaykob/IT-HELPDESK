<x-guest-layout>
    <div class="max-w-md mx-auto mt-10 bg-white p-6 rounded-lg shadow-lg border-t-4 border-green-500 text-center">
        <div class="mb-4">
            <svg class="h-16 w-16 text-green-500 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
            </svg>
        </div>
        <h2 class="text-2xl font-bold text-gray-800 mb-2">Thank You!</h2>
        <p class="text-gray-600">Your feedback has been recorded.</p>
        <div class="mt-6">
            <a href="{{ url('/') }}" class="text-blue-500 hover:underline">Return to Home</a>
        </div>
    </div>
</x-guest-layout>