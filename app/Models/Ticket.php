<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Ticket extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'message',
        'priority',
        'status',
        'assigned_to',
        'uuid',
        'attachment',
        'ticket_id',
        'sla_due_at',
        'resolved_at',       // <--- Ensure this is here
        'first_response_at', // <--- Ensure this is here
        'reopen_count',
        'csat_rating',
        'csat_comment',
        'csat_submitted_at', // <--- Ensure this is here
    ];

    // THIS IS THE FIX:
    protected $casts = [
        'sla_due_at' => 'datetime',
<<<<<<< HEAD
        'resolved_at' => 'datetime',
        'first_response_at' => 'datetime',
        'csat_submitted_at' => 'datetime',
=======
        'resolved_at' => 'datetime',        // <--- Add this
        'first_response_at' => 'datetime',  // <--- Add this
        'csat_submitted_at' => 'datetime',  // <--- Add this
>>>>>>> beff63ba3a3f739ece7eb4abd93f939811795823
    ];

    // Auto-generate UUID when a ticket is created
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->uuid)) {
                $model->uuid = (string) Str::uuid();
            }
        });
    }

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class)->latest();
    }

    protected static function booted()
    {
        static::creating(function ($ticket) {
            // 1. Generate Friendly ID
            $year = date('y');
            $random = strtoupper(\Illuminate\Support\Str::random(5));
            $ticket->ticket_id = "HD-{$year}-{$random}";

            // 2. Set SLA Deadline
            $priority = strtolower(trim($ticket->priority));
            $policy = \App\Models\SlaPolicy::where('priority', $priority)->first();

            if ($policy) {
                $ticket->sla_due_at = now()->addHours($policy->response_time_in_hours);
            } else {
                // Fallback (72 hours)
                $ticket->sla_due_at = now()->addHours(72);
            }
        });
    }

    public function jobCards()
    {
        return $this->hasMany(JobCard::class);
    }

    public function assignedAgent()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function collaborators()
    {
        return $this->belongsToMany(User::class, 'ticket_collaborators');
    }
    
    // Audit Logs Relationship
    public function auditLogs()
    {
        return $this->hasMany(AuditLog::class)->latest();
    }

    // Audit Logs Relationship
    public function auditLogs()
    {
        return $this->hasMany(AuditLog::class)->latest();
    }

    // Check if a specific user has access to this ticket
    public function canBeAccessedBy(User $user): bool
    {
        // Admins see everything
        if ($user->isAdmin()) return true;

        // Requestor sees their own
        if ($this->user_id === $user->id) return true;

        // Assigned Agent sees theirs
        if ($this->assigned_to === $user->id) return true;

        // Collaborators see the ticket
        return $this->collaborators->contains($user->id);
    }

    // Check if the ticket is in Read-Only mode
    public function isReadOnly(): bool
    {
        return $this->status === 'closed';
    }
<<<<<<< HEAD

    protected function attachment(): Attribute
    {
        return Attribute::make(
            get: function ($value) {
                if (empty($value)) {
                    return [];
                }

                // Try to decode as JSON (New format)
                $decoded = json_decode($value, true);

                // If it successfully decoded into an array, return it
                if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                    return $decoded;
                }

                // If it failed to decode, it must be a legacy string path.
                // Wrap it in an array so the Blade template doesn't break.
                return [$value];
            },

            // When saving to the database, always encode it as JSON
            set: fn($value) => is_array($value) ? json_encode($value) : null,
        );
    }
}
=======
}
>>>>>>> beff63ba3a3f739ece7eb4abd93f939811795823
