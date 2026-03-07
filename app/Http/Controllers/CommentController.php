<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\TicketReplyNotification;

class CommentController extends Controller
{
    public function store(Request $request, Ticket $ticket)
    {
        // 1. Validation includes the new attachments array
        $request->validate([
            'message' => 'required|string',
            'is_internal' => 'nullable|boolean',
            'attachments' => 'nullable|array|max:5',
            'attachments.*' => 'file|mimes:jpeg,png,jpg,gif,pdf,txt,zip,csv,doc,docx|max:2048',
        ]);

<<<<<<< HEAD
        // 2. Process File Uploads
        $attachmentPaths = [];
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                // Storing in a subfolder 'attachments/comments' for better organization
                $attachmentPaths[] = $file->store('attachments/comments', 'public');
=======
        // If this is an Agent replying publicly, and FRT hasn't been set yet...
        if ($user->isAgent() && !$isInternal && is_null($ticket->first_response_at)) {
            $ticket->update(['first_response_at' => now()]);
        }

        // 3. SMART STATUS UPDATE: Only trigger if the note is PUBLIC
        if (!$isInternal) {
            if ($user->id === $ticket->user_id) {
                // Customer replied -> Move back to Open for Agent attention
                $ticket->update(['status' => 'open']);
            } else {
                // Staff replied -> Move to Pending Customer
                $ticket->update(['status' => 'pending_customer']);
>>>>>>> beff63ba3a3f739ece7eb4abd93f939811795823
            }
        }

        // 3. Create the Comment
        $comment = $ticket->comments()->create([
            'user_id' => Auth::id(),
            'message' => $request->message,
            'is_internal' => $request->boolean('is_internal'),
            'attachment' => !empty($attachmentPaths) ? $attachmentPaths : null,
        ]);

        // 4. Send Email Notification (Skip if internal)
        if (!$comment->is_internal) {

            /** @var \App\Models\User $user */
            $user = Auth::user(); // <--- This PHPDoc tells Intelephense exactly what model this is

            $recipient = $user->isAgent() ? $ticket->user->email : ($ticket->assignedAgent?->email ?? null);

            if ($recipient) {
                try {
                    Mail::to($recipient)->send(new TicketReplyNotification($ticket, $comment));
                } catch (\Exception $e) {
                    // Log email error
                }
            }
        }

        return back()->with('status', 'Your reply has been posted.');
    }
}
