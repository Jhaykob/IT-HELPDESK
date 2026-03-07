<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_active',
        'phone',      // <--- NEW
        'department', // <--- NEW
        'avatar',     // <--- NEW
    ];

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isAgent(): bool
    {
        return in_array($this->role, ['agent', 'admin']);
    }

    public function isUser(): bool
    {
        return $this->role === 'user';
    }

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }

    public function assignedTickets()
    {
        return $this->hasMany(Ticket::class, 'assigned_to');
    }
<<<<<<< HEAD

    // --- QUICK STATS HELPERS ---
    public function getActiveTicketsCountAttribute()
    {
        return $this->tickets()->whereIn('status', ['new', 'open', 'pending_customer'])->count();
    }

    public function getResolvedTicketsCountAttribute()
    {
        return $this->tickets()->whereIn('status', ['resolved', 'closed'])->count();
    }

    public function getClaimedTicketsCountAttribute()
    {
        return $this->assignedTickets()->count();
    }
=======
>>>>>>> beff63ba3a3f739ece7eb4abd93f939811795823
}
