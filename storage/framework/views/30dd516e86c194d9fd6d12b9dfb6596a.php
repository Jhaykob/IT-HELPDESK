<!DOCTYPE html>
<html>
<head>
    <title>New Ticket Created</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">

    <h2>New Support Request</h2>
    <p>A new ticket has been created by <strong><?php echo e($ticket->user->name); ?></strong>.</p>

    <div style="background: #f9f9f9; padding: 15px; border-left: 4px solid #3b82f6; margin: 20px 0;">
        <p><strong>Title:</strong> <?php echo e($ticket->title); ?></p>
        <p><strong>Category:</strong> <?php echo e($ticket->category->name); ?></p>
        <p><strong>Priority:</strong> <?php echo e(ucfirst($ticket->priority)); ?></p>
        <p><strong>Message:</strong></p>
        <p><?php echo e($ticket->message); ?></p>
    </div>

    <p>
        <a href="<?php echo e(route('tickets.show', $ticket)); ?>" style="background: #3b82f6; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;">
            View Ticket
        </a>
    </p>

</body>
</html><?php /**PATH C:\Users\Free Spirit\codes\helpdesk-app\resources\views/emails/ticket_created.blade.php ENDPATH**/ ?>