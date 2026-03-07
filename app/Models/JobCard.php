<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobCard extends Model
{
    // Ensure all these fields are in your fillable array
    protected $fillable = [
        'title',
        'technician_id',
        'ticket_id',
        'priority',
        'status',
        'location',
        'device_name',
        'scope_of_work',
        'checklist',
        'technician_notes',
        'materials_used',
        'signature_url',
        'signed_at'
    ];

    protected $casts = [
        'checklist' => 'array', // THIS MUST BE HERE
        'signed_at' => 'datetime',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function technician()
    {
        return $this->belongsTo(User::class, 'technician_id');
    }

    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }
}
