<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TicketCollaboratorController extends Controller
{
    public function store(Request $request, Ticket $ticket)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Security: Only the owner (assigned agent) or an Admin can add others
        if (Auth::id() !== $ticket->assigned_to && !$user->isAdmin()) {
            abort(403, 'Only the ticket owner can add collaborators.');
        }

        $request->validate([
            'user_id' => 'required|exists:users,id'
        ]);

        // This adds the user to the pivot table without removing existing ones
        $ticket->collaborators()->syncWithoutDetaching([$request->user_id]);

        return back()->with('status', 'Agent added as a collaborator!');
    }
}
