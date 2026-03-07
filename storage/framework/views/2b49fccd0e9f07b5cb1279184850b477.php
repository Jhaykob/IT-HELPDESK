<!DOCTYPE html>
<html>
<head>
    <title>Ticket Resolved</title>
</head>
<body style="font-family: Arial, sans-serif;">
    <h2>Your Ticket has been Resolved</h2>
    <p>Hello <?php echo e($ticket->user->name); ?>,</p>
    
    <p>Your ticket <strong><?php echo e($ticket->ticket_id); ?> - <?php echo e($ticket->title); ?></strong> has been marked as resolved.</p>
    
    <p>If you have a moment, we would love your feedback to help us improve.</p>
    
    <p style="margin: 20px 0;">
        <a href="<?php echo e(route('tickets.rate', $ticket->id)); ?>" style="background-color: #dc2626; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;">Rate Support</a>
    </p>
    
    <p>If you did not request this, please reply to this email to reopen the ticket.</p>
    
    <p>Thanks,<br>IT Helpdesk Team</p>
</body>
</html><?php /**PATH C:\Users\Free Spirit\codes\helpdesk-app\resources\views/emails/ticket_resolved.blade.php ENDPATH**/ ?>