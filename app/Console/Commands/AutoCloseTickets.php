<?php

namespace App\Console\Commands;

use App\Models\Ticket;
use App\Mail\TicketResolved;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class AutoCloseTickets extends Command
{
  protected $signature = 'tickets:autoclose';
  protected $description = 'Close tickets that have been resolved for 48 hours without customer response';

  public function handle()
  {
    $this->info('Scanning for stale resolved tickets...');

    // Find tickets Resolved > 48 hours ago
    $staleTickets = Ticket::where('status', 'resolved')
      ->where('resolved_at', '<=', now()->subHours(48))
      ->get();

    $count = 0;

    foreach ($staleTickets as $ticket) {
      // 1. Close Ticket
      $ticket->update(['status' => 'closed']);

      // 2. Send CSAT Email (Since they didn't reject it)
      try {
        Mail::to($ticket->user->email)->send(new TicketResolved($ticket));
      } catch (\Exception $e) {
        // Log error
      }

      $this->info("Closed Ticket: {$ticket->ticket_id}");
      $count++;
    }

    $this->info("Processed {$count} tickets.");
  }
}
