<?php

namespace App\Http\Controllers;

use App\Models\JobCard;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JobCardUserController extends Controller
{
    public function show(JobCard $jobCard)
    {
        // SECURITY: Ensure the logged-in user owns the related ticket
        if ($jobCard->ticket->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access to this Job Card.');
        }

        return view('job-cards.show', compact('jobCard'));
    }

    public function sign(Request $request, JobCard $jobCard)
    {
        // SECURITY CHECK
        if ($jobCard->ticket->user_id !== Auth::id()) {
            abort(403, 'Unauthorized.');
        }

        $request->validate(['signature' => 'required']);

        // Save Signature Logic (Same as before)
        $image_parts = explode(";base64,", $request->signature);
        $image_base64 = base64_decode($image_parts[1]);
        $fileName = 'sig_' . $jobCard->id . '_' . time() . '.png';

        if (!file_exists(public_path('uploads/signatures'))) {
            mkdir(public_path('uploads/signatures'), 0777, true);
        }

        file_put_contents(public_path('uploads/signatures/' . $fileName), $image_base64);

        // Mark as Delivered/Signed
        $jobCard->update([
            'signature_url' => 'uploads/signatures/' . $fileName,
            'signed_at' => now(),
            // Optional: You might want a specific status like 'Delivered' here
            'status' => 'Completed'
        ]);

        return back()->with('status', 'Thank you! Job Card signed successfully.');
    }
}
