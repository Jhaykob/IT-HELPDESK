<!DOCTYPE html>
<html>
<head>
    <title>Confirm Resolution</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <h2>Did we fix your issue?</h2>
    <p>Hello <?php echo e($ticket->user->name); ?>,</p>
    
    <p>Our agent has marked your ticket <strong><?php echo e($ticket->ticket_id); ?> - <?php echo e($ticket->title); ?></strong> as <strong>Resolved</strong>.</p>
    
    <p>Please confirm if the solution works for you.</p>
    
    <div style="margin: 30px 0;">
        <a href="<?php echo e($confirmUrl); ?>" style="background-color: #16a34a; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; margin-right: 15px; font-weight: bold;">
            Yes, Close Ticket
        </a>

        <a href="<?php echo e($rejectUrl); ?>" style="background-color: #dc2626; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; font-weight: bold;">
            No, It's Still Broken
        </a>
    </div>
    
    <p style="font-size: 0.9em; color: #666;">
        <em>Note: If we don't hear from you in 48 hours, this ticket will be closed automatically.</em>
    </p>
    
    <p>Thanks,<br>IT Helpdesk Team</p>
</body>
</html><?php /**PATH C:\Users\Free Spirit\codes\helpdesk-app\resources\views/emails/ticket_confirmation.blade.php ENDPATH**/ ?>