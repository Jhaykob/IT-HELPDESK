<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\TicketCreated;
use App\Mail\TicketResolutionConfirmation; // <--- The "Yes/No" Confirmation Email
use App\Models\User;

class TicketController extends Controller
{
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

<<<<<<< HEAD
        if ($user->isAgent()) {
            // Agents see all, newest first
            $tickets = Ticket::with('user', 'category')->latest()->paginate(10);
        } else {
            // Users see their own
            $tickets = Ticket::where('user_id', $user->id)->latest()->paginate(10);
        }

        return view('tickets.index', compact('tickets'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('tickets.create', compact('categories'));
=======
    if ($user->isAgent()) {
      // Agents see all, newest first
      $tickets = Ticket::with('user', 'category')->latest()->paginate(10);
    } else {
      // Users see their own
      $tickets = Ticket::where('user_id', $user->id)->latest()->paginate(10);
    }

    return view('tickets.index', compact('tickets'));
  }

  public function create()
  {
    $categories = Category::all();
    return view('tickets.create', compact('categories'));
  }

  public function store(Request $request)
  {
    $request->validate([
      'title' => 'required|string|max:255',
      'message' => 'required|string',
      'category_id' => 'required|exists:categories,id',
      'priority' => 'required|in:low,medium,high',
      'attachment' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    $attachmentPath = null;
    if ($request->hasFile('attachment')) {
      $attachmentPath = $request->file('attachment')->store('attachments', 'public');
>>>>>>> beff63ba3a3f739ece7eb4abd93f939811795823
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'message' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'priority' => 'required|in:low,medium,high',
            // DOMINO FIX: Validate an array of files (Max 5 files)
            'attachments' => 'nullable|array|max:5',
            'attachments.*' => 'file|mimes:jpeg,png,jpg,gif,pdf,txt,zip,csv,doc,docx|max:2048',
        ]);

<<<<<<< HEAD
        $attachmentPaths = [];
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $attachmentPaths[] = $file->store('attachments', 'public');
            }
        }

        $ticket = Ticket::create([
            'user_id' => Auth::id(),
            'category_id' => $request->category_id,
            'title' => $request->title,
            'message' => $request->message,
            'priority' => $request->priority,
            // Store the array. If empty, store null.
            'attachment' => !empty($attachmentPaths) ? $attachmentPaths : null,
        ]);

        // Notify Admin
        try {
            Mail::to('admin@example.com')->send(new TicketCreated($ticket));
        } catch (\Exception $e) {
            // Log error
        }

        return redirect()->route('tickets.index')->with('status', 'Ticket created successfully!');
=======
    // Notify Admin
    try {
      Mail::to('admin@example.com')->send(new TicketCreated($ticket));
    } catch (\Exception $e) {
      // Log error
>>>>>>> beff63ba3a3f739ece7eb4abd93f939811795823
    }

    public function show(Ticket $ticket)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if (!$ticket->canBeAccessedBy($user)) {
            return redirect()->route('tickets.index')
                ->with('error', 'This ticket is locked. You must be added as a collaborator to view details.');
        }

<<<<<<< HEAD
        $ticket->load(['user', 'category', 'comments.user', 'assignedAgent', 'collaborators', 'jobCards']);

        return view('tickets.show', compact('ticket'));
    }

    public function update(Request $request, Ticket $ticket)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
=======
    if (!$ticket->canBeAccessedBy($user)) {
      return redirect()->route('tickets.index')
        ->with('error', 'This ticket is locked. You must be added as a collaborator to view details.');
    }

    $ticket->load(['user', 'category', 'comments.user', 'assignedAgent', 'collaborators', 'jobCards']);
>>>>>>> beff63ba3a3f739ece7eb4abd93f939811795823

        if (!$user->isAgent() && $user->id !== $ticket->user_id) {
            abort(403, 'You do not have permission to update this ticket.');
        }

<<<<<<< HEAD
        $request->validate([
            'status' => 'required|in:open,pending_customer,resolved,closed'
        ]);

        $oldStatus = $ticket->status;

        // Update the status
        $ticket->update(['status' => $request->status]);

        // 1. RESOLUTION LOGIC: Send Confirmation Email (Verify then Rate)
        if ($request->status === 'resolved' && $oldStatus !== 'resolved') {
            $ticket->update(['resolved_at' => now()]);

            try {
                // Sends the email with "Yes, Close" and "No, Reopen" buttons
                Mail::to($ticket->user->email)->send(new TicketResolutionConfirmation($ticket));
            } catch (\Exception $e) {
                // Log error
            }
        }

        // 2. REOPEN TRACKING (Efficiency KPI)
        if (in_array($oldStatus, ['resolved', 'closed']) && $request->status === 'open') {
            $ticket->increment('reopen_count');
        }

        return back()->with('status', 'Ticket status updated!');
    }

    public function claim(Ticket $ticket)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ($user->isAgent() && is_null($ticket->assigned_to)) {
            $ticket->update([
                'assigned_to' => $user->id,
                'status' => 'open'
            ]);

            return back()->with('status', 'You have successfully claimed this ticket.');
        }

        abort(403, 'This ticket has already been claimed or you are not authorized.');
    }

    public function reassign(Request $request, Ticket $ticket)
    {
        $request->validate([
            'assigned_to' => 'required|exists:users,id',
            'reason' => 'required|string|max:500',
        ]);

        $oldAgentName = $ticket->assignedAgent?->name ?? 'Unassigned';
        $newAgent = User::findOrFail($request->assigned_to);

        $ticket->update([
            'assigned_to' => $request->assigned_to,
        ]);

        $ticket->comments()->create([
            'user_id' => Auth::id(),
            'message' => "REASSIGNMENT: Ticket moved from {$oldAgentName} to {$newAgent->name}. Reason: {$request->reason}",
            'is_internal' => true,
        ]);

        $ticket->auditLogs()->create([
            'user_id' => Auth::id(),
            'action' => 'Ticket Reassigned',
            'description' => "Changed ownership from {$oldAgentName} to {$newAgent->name}.",
            'metadata' => [
                'old_agent_id' => $ticket->getOriginal('assigned_to'),
                'new_agent_id' => $newAgent->id,
                'reason' => $request->reason,
            ],
        ]);

        return back()->with('status', "Ticket successfully moved to {$newAgent->name}.");
=======
  public function update(Request $request, Ticket $ticket)
  {
    /** @var \App\Models\User $user */
    $user = Auth::user();

    if (!$user->isAgent() && $user->id !== $ticket->user_id) {
      abort(403, 'You do not have permission to update this ticket.');
>>>>>>> beff63ba3a3f739ece7eb4abd93f939811795823
    }

    public function cancel(Request $request, Ticket $ticket)
    {
        $request->validate([
            'reason' => 'required|string|max:500',
        ]);

<<<<<<< HEAD
        $ticket->update(['status' => 'cancelled']);

        $ticket->comments()->create([
            'user_id' => Auth::id(),
            'message' => "CANCELLATION: Ticket cancelled. Reason: {$request->reason}",
            'is_internal' => true,
        ]);

        return redirect()->route('tickets.index')->with('status', 'Ticket has been cancelled.');
=======
    $oldStatus = $ticket->status;

    // Update the status
    $ticket->update(['status' => $request->status]);

    // 1. RESOLUTION LOGIC: Send Confirmation Email (Verify then Rate)
    if ($request->status === 'resolved' && $oldStatus !== 'resolved') {
      $ticket->update(['resolved_at' => now()]);

      try {
        // Sends the email with "Yes, Close" and "No, Reopen" buttons
        Mail::to($ticket->user->email)->send(new TicketResolutionConfirmation($ticket));
      } catch (\Exception $e) {
        // Log error
      }
    }

    // 2. REOPEN TRACKING (Efficiency KPI)
    if (in_array($oldStatus, ['resolved', 'closed']) && $request->status === 'open') {
      $ticket->increment('reopen_count');
>>>>>>> beff63ba3a3f739ece7eb4abd93f939811795823
    }

    // --- CSAT / RATING METHODS (Guest Friendly) ---

    public function rate(Ticket $ticket)
    {
        // 1. Security Check: Only allow if Resolved or Closed
        if (!in_array($ticket->status, ['resolved', 'closed'])) {
            abort(403, 'This ticket is not ready for rating.');
        }

<<<<<<< HEAD
        // 2. Duplicate Check: If already rated, show info page
        if ($ticket->csat_rating) {
            return view('tickets.rated_already');
        }
=======
    if ($user->isAgent() && is_null($ticket->assigned_to)) {
      $ticket->update([
        'assigned_to' => $user->id,
        'status' => 'open'
      ]);
>>>>>>> beff63ba3a3f739ece7eb4abd93f939811795823

        return view('tickets.rate', compact('ticket'));
    }

    public function storeRating(Request $request, Ticket $ticket)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:500'
        ]);

        // Save the feedback
        $ticket->update([
            'csat_rating' => $request->rating,
            'csat_comment' => $request->comment,
            'csat_submitted_at' => now()
        ]);

<<<<<<< HEAD
        // Return the public Thank You page (No login required)
        return view('tickets.thank_you');
    }
=======
    $oldAgentName = $ticket->assignedAgent?->name ?? 'Unassigned';
    $newAgent = User::findOrFail($request->assigned_to);

    $ticket->update([
      'assigned_to' => $request->assigned_to,
    ]);

    $ticket->comments()->create([
      'user_id' => Auth::id(),
      'message' => "REASSIGNMENT: Ticket moved from {$oldAgentName} to {$newAgent->name}. Reason: {$request->reason}",
      'is_internal' => true,
    ]);

    $ticket->auditLogs()->create([
      'user_id' => Auth::id(),
      'action' => 'Ticket Reassigned',
      'description' => "Changed ownership from {$oldAgentName} to {$newAgent->name}.",
      'metadata' => [
        'old_agent_id' => $ticket->getOriginal('assigned_to'),
        'new_agent_id' => $newAgent->id,
        'reason' => $request->reason,
      ],
    ]);

    return back()->with('status', "Ticket successfully moved to {$newAgent->name}.");
  }

  public function cancel(Request $request, Ticket $ticket)
  {
    $request->validate([
      'reason' => 'required|string|max:500',
    ]);

    $ticket->update(['status' => 'cancelled']);

    $ticket->comments()->create([
      'user_id' => Auth::id(),
      'message' => "CANCELLATION: Ticket cancelled. Reason: {$request->reason}",
      'is_internal' => true,
    ]);

    return redirect()->route('tickets.index')->with('status', 'Ticket has been cancelled.');
  }

  // --- CSAT / RATING METHODS (Guest Friendly) ---

  public function rate(Ticket $ticket)
  {
    // 1. Security Check: Only allow if Resolved or Closed
    if (!in_array($ticket->status, ['resolved', 'closed'])) {
      abort(403, 'This ticket is not ready for rating.');
    }

    // 2. Duplicate Check: If already rated, show info page
    if ($ticket->csat_rating) {
      return view('tickets.rated_already');
    }

    return view('tickets.rate', compact('ticket'));
  }

  public function storeRating(Request $request, Ticket $ticket)
  {
    $request->validate([
      'rating' => 'required|integer|min:1|max:5',
      'comment' => 'nullable|string|max:500'
    ]);

    // Save the feedback
    $ticket->update([
      'csat_rating' => $request->rating,
      'csat_comment' => $request->comment,
      'csat_submitted_at' => now()
    ]);

    // Return the public Thank You page (No login required)
    return view('tickets.thank_you');
  }
>>>>>>> beff63ba3a3f739ece7eb4abd93f939811795823
}
