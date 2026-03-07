<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Job Completion Sign-Off') }}
            </h2>
            @if($jobCard->ticket)
                <a href="{{ route('tickets.show', $jobCard->ticket) }}" class="text-sm text-blue-600 hover:underline font-bold">
                    &larr; Back to Ticket
                </a>
            @endif
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            
            <div class="bg-white shadow-sm sm:rounded-lg p-6 mb-6 border-t-4 border-blue-500">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h3 class="text-xl font-bold text-gray-900">{{ $jobCard->title }}</h3>
                        <p class="text-sm text-gray-500">Service for: <span class="text-gray-800 font-medium">{{ $jobCard->device_name ?? 'General Device' }}</span></p>
                    </div>
                    <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-xs font-bold uppercase tracking-wide">
                        {{ $jobCard->status }}
                    </span>
                </div>
                
                <div class="border-t pt-4 mt-4">
                    <h4 class="font-bold text-gray-700 mb-2">Work Performed:</h4>
                    <p class="text-gray-600 whitespace-pre-line text-sm leading-relaxed">{{ $jobCard->scope_of_work }}</p>
                </div>

                @if(!empty($jobCard->checklist))
                    <div class="mt-8 bg-gray-50 rounded-xl p-6 border border-gray-200">
                        <h4 class="text-sm font-extrabold text-gray-900 uppercase tracking-widest mb-4 flex items-center gap-2">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                            Technical Verification
                        </h4>
                        
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            @php
                                // FIX: Robust check to handle both old strings and new arrays
                                $items = is_string($jobCard->checklist) ? explode(',', $jobCard->checklist) : ($jobCard->checklist ?? []);
                            @endphp

                            @foreach($items as $item)
                                @if(trim($item))
                                    <div class="flex items-center gap-3 bg-white p-3 rounded-lg border border-gray-100 shadow-sm">
                                        <div class="flex-shrink-0">
                                            <span class="flex items-center justify-center w-6 h-6 bg-green-100 rounded-full">
                                                <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 20 20"><path d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"></path></svg>
                                            </span>
                                        </div>
                                        <span class="text-sm font-medium text-gray-700">{{ trim($item) }}</span>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                @endif

                @if($jobCard->technician_notes)
                <div class="bg-gray-50 p-4 rounded mt-4 text-sm text-gray-600 italic border-l-2 border-gray-300">
                    "{{ $jobCard->technician_notes }}" <br>
                    <span class="font-bold not-italic text-gray-800">- {{ $jobCard->technician->name }} (Technician)</span>
                </div>
                @endif
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h4 class="font-bold text-gray-800 mb-2">Client Acceptance</h4>
                <p class="text-sm text-gray-600 mb-6">By signing below, I confirm that the work described above has been completed to my satisfaction.</p>

                @if($jobCard->signature_url)
                    <div class="text-center border-2 border-green-100 bg-green-50 p-6 rounded-lg">
                        <p class="text-green-700 font-bold mb-4 flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                            SIGNED & ACCEPTED
                        </p>
                        <img src="{{ asset($jobCard->signature_url) }}" class="mx-auto h-24 border-b border-gray-300">
                        <p class="text-xs text-gray-400 mt-2 italic">Captured on {{ $jobCard->signed_at->format('M d, Y h:i A') }}</p>
                    </div>
                @else
                    <script src="https://cdn.jsdelivr.net/npm/signature_pad@4.0.0/dist/signature_pad.umd.min.js"></script>
                    
                    <form action="{{ route('job-cards.user-sign', $jobCard) }}" method="POST" id="user-sig-form">
                        @csrf
                        <div class="border border-gray-300 rounded-md shadow-inner bg-gray-50 overflow-hidden">
                            <canvas id="signature-pad" class="w-full h-48 cursor-crosshair"></canvas>
                        </div>
                        <input type="hidden" name="signature" id="signature-input">
                        
                        <div class="flex justify-between items-center mt-4">
                            <button type="button" onclick="signaturePad.clear()" class="text-xs font-bold text-red-600 hover:text-red-800 uppercase tracking-tight">
                                Clear Signature
                            </button>
                            <button type="button" onclick="submitUserSignature()" class="bg-green-600 text-white font-bold py-2 px-8 rounded shadow hover:bg-green-700 transition">
                                Confirm & Accept Work
                            </button>
                        </div>
                    </form>

                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            var canvas = document.getElementById('signature-pad');
                            
                            function resizeCanvas() {
                                var ratio = Math.max(window.devicePixelRatio || 1, 1);
                                canvas.width = canvas.offsetWidth * ratio;
                                canvas.height = canvas.offsetHeight * ratio;
                                canvas.getContext("2d").scale(ratio, ratio);
                            }

                            window.onresize = resizeCanvas;
                            resizeCanvas();

                            window.signaturePad = new SignaturePad(canvas, {
                                backgroundColor: 'rgb(249, 250, 251)'
                            });

                            window.submitUserSignature = function() {
                                if (signaturePad.isEmpty()) {
                                    alert("Please provide your signature before submitting.");
                                } else {
                                    document.getElementById('signature-input').value = signaturePad.toDataURL('image/png');
                                    document.getElementById('user-sig-form').submit();
                                }
                            };
                        });
                    </script>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>