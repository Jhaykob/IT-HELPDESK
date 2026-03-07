<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class CloseResolvedTickets extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:close-resolved-tickets';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Find tickets resolved more than 3 days ago that haven't been closed
        $tickets = \App\Models\Ticket::where('status', 'resolved')
            ->where('resolved_at', '<=', now()->subDays(3))
            ->get();

        foreach ($tickets as $ticket) {
            $ticket->update(['status' => 'closed']);
            $this->info("Ticket #{$ticket->id} auto-closed.");
        }
    }
}
