<?php

namespace App\Mail;

use App\Models\Ticket;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TicketCreated extends Mailable
{
    use Queueable, SerializesModels;

    public $ticket;

    // 1. Accept the ticket in the constructor
    public function __construct(Ticket $ticket)
    {
        $this->ticket = $ticket;
    }

    // 2. Define the Subject
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New Helpdesk Ticket: #' . substr($this->ticket->uuid, 0, 8),
        );
    }

    // 3. Point to the View
    public function content(): Content
    {
        return new Content(
            view: 'emails.ticket_created',
        );
    }
}
