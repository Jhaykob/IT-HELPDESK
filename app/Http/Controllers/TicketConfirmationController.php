<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL; // Import URL facade

class TicketConfirmationController extends Controller
{
  // User clicks "Yes, it works"
  public function confirm(Request $request, Ticket $ticket)
  {
    // 1. ONE-TIME USE CHECK
    // If already closed, don't re-close it. Just send them to the rating page.
    if ($ticket->status === 'closed') {
      // Generate a signed link to allow guest access to the rating page
      $rateUrl = URL::signedRoute('tickets.rate', ['ticket' => $ticket->id]);
      return redirect($rateUrl);
    }

    // 2. Close the ticket
    $ticket->update(['status' => 'closed']);

    // 3. DIRECT REDIRECT TO FEEDBACK (No Login Required)
    // We generate a signed URL so they can access the rate page as a guest
    $rateUrl = URL::signedRoute('tickets.rate', ['ticket' => $ticket->id]);

    return redirect($rateUrl)->with('status', 'Ticket closed. Please rate your experience.');
  }

  // User clicks "No, it's still broken"
  public function reject(Request $request, Ticket $ticket)
  {
    // 1. ONE-TIME USE CHECK
    if ($ticket->status === 'open') {
      return redirect()->route('tickets.show', $ticket->id)
        ->with('status', 'This ticket is already open and being reviewed.');
    }

    // 2. Reopen the ticket
    $ticket->update(['status' => 'open']);

    // 3. Track the "Bounce"
    $ticket->increment('reopen_count');

    // 4. Add a system note
    $ticket->comments()->create([
      'user_id' => $ticket->user_id,
      'message' => 'SYSTEM: Customer rejected the resolution. Ticket reopened.',
      'is_internal' => true,
    ]);

    // Redirect to ticket (This will trigger login, which is expected for further discussion)
    return redirect()->route('tickets.show', $ticket->id)
      ->with('status', 'Ticket has been reopened. An agent will review it shortly.');
  }
}
