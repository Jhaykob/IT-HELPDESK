<!DOCTYPE html>
<html>
<head>
    <title>New Reply</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">

    <h2>Update on Ticket #{{ substr($ticket->uuid, 0, 8) }}</h2>
    <p><strong>{{ $comment->user->name }}</strong> has replied to your ticket:</p>

    <div style="background: #f0fdf4; padding: 15px; border-left: 4px solid #22c55e; margin: 20px 0;">
        <p>{{ $comment->message }}</p>
    </div>

    <p>
        <a href="{{ route('tickets.show', $ticket) }}" style="background: #22c55e; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;">
            View Conversation
        </a>
    </p>

    <p style="font-size: 12px; color: #777; margin-top: 30px;">
        Ticket Status: <strong>{{ ucfirst($ticket->status) }}</strong>
    </p>

</body>
</html>