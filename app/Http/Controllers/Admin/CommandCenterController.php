<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobCard;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Http\Request;

class CommandCenterController extends Controller
{
  public function index()
  {
    // ZONE A: TRIAGE (Incoming Chaos)
    // Fetch tickets that are unassigned OR high priority/emergency that aren't resolved
    $triageTickets = Ticket::with(['user', 'category'])
      ->where(function ($q) {
        $q->where('status', 'open')
          ->orWhere('status', 'new'); // Assuming 'new' exists or matches your default
      })
      ->where(function ($q) {
        $q->whereNull('assigned_to')
          ->orWhere('priority', 'high')
          ->orWhere('priority', 'emergency');
      })
      ->where('status', '!=', 'resolved')
      ->where('status', '!=', 'closed')
      ->orderBy('priority', 'desc') // High priority first
      ->orderBy('created_at', 'asc') // Oldest first (prevent starvation)
      ->take(10)
      ->get();

    // ZONE B: FIELD OPS (Boots on the Ground)
    // Active Job Cards only (Assigned or In Progress)
    $activeJobs = JobCard::with(['technician', 'ticket'])
      ->whereIn('status', ['Assigned', 'In Progress'])
      ->latest('updated_at')
      ->get();

    // ZONE C: WATCHTOWER (Team Status)
    // 1. Agent Load: Who is free?
    $agents = User::whereIn('role', ['agent', 'admin'])
      ->where('is_active', true)
      ->withCount(['tickets as active_ticket_count' => function ($query) {
        $query->whereIn('status', ['open', 'pending_customer']);
      }])
      ->get()
      ->sortBy('active_ticket_count'); // Show free agents first

    // 2. SLA Radar: Tickets breaching in the next 4 hours
    $slaRisks = Ticket::where('status', '!=', 'resolved')
      ->where('status', '!=', 'closed')
      ->where('sla_due_at', '<=', now()->addHours(4))
      ->orderBy('sla_due_at', 'asc')
      ->take(5)
      ->get();

    return view('admin.command_center.index', compact('triageTickets', 'activeJobs', 'agents', 'slaRisks'));
  }
}
