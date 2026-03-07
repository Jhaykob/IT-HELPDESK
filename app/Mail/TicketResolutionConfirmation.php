<?php

namespace App\Mail;

use App\Models\Ticket;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\URL;

class TicketResolutionConfirmation extends Mailable
{
  use Queueable, SerializesModels;

  public $confirmUrl;
  public $rejectUrl;

  public function __construct(public Ticket $ticket)
  {
    // Generate secure signed URLs valid for 7 days
    $this->confirmUrl = URL::signedRoute('tickets.confirm-resolution', ['ticket' => $ticket->id]);
    $this->rejectUrl = URL::signedRoute('tickets.reject-resolution', ['ticket' => $ticket->id]);
  }

  public function envelope(): Envelope
  {
    return new Envelope(
      subject: 'Action Required: Please confirm resolution for Ticket ' . $this->ticket->ticket_id,
    );
  }

  public function content(): Content
  {
    return new Content(
      view: 'emails.ticket_confirmation',
    );
  }
}
