<?php

namespace App\Console\Commands;

use App\Models\Ticket;
use Illuminate\Console\Command;

class BackfillTicketAnalytics extends Command
{
    protected $signature = 'tickets:backfill';
    protected $description = 'Calculate missing analytics dates for historical tickets';

    public function handle()
    {
        $this->info('Starting Analytics Backfill...');

        $tickets = Ticket::all();
        $bar = $this->output->createProgressBar($tickets->count());

        foreach ($tickets as $ticket) {
            // 1. Fix "Resolved At"
            // If ticket is closed/resolved but has no date, use updated_at as a best guess
            if (in_array($ticket->status, ['resolved', 'closed']) && is_null($ticket->resolved_at)) {
                $ticket->resolved_at = $ticket->updated_at;
            }

            // 2. Fix "First Response At"
            // Find the earliest comment by an Agent (who is not the ticket creator)
            if (is_null($ticket->first_response_at)) {
                $firstAgentReply = $ticket->comments()
                    ->whereHas('user', function ($q) {
                        $q->whereIn('role', ['agent', 'admin']);
                    })
                    ->where('user_id', '!=', $ticket->user_id) // Exclude own replies
                    ->orderBy('created_at', 'asc')
                    ->first();

                if ($firstAgentReply) {
                    $ticket->first_response_at = $firstAgentReply->created_at;
                }
            }

            // 3. Fix "UUID" (Just in case old tickets missed it)
            if (empty($ticket->uuid)) {
                $ticket->uuid = (string) \Illuminate\Support\Str::uuid();
            }

            $ticket->save();
            $bar->advance();
        }

        $bar->finish();
        $this->newLine();
        $this->info('Backfill Complete! Your reports should now reflect historical data.');
    }
}
