<?php

namespace App\Mail;

use App\Models\Comment;
use App\Models\Ticket;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TicketReplyNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $ticket;
    public $comment;

    // 1. Accept Ticket AND Comment
    public function __construct(Ticket $ticket, Comment $comment)
    {
        $this->ticket = $ticket;
        $this->comment = $comment;
    }

    // 2. Subject Line
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New Reply on Ticket #' . substr($this->ticket->uuid, 0, 8),
        );
    }

    // 3. View
    public function content(): Content
    {
        return new Content(
            view: 'emails.ticket_reply',
        );
    }
}
