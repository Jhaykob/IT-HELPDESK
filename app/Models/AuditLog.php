<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
  use HasFactory;

  protected $fillable = [
    'user_id',
    'action',       // e.g. "Ticket Reassigned"
    'description',  // e.g. "Changed owner from John to Jane"
    'metadata',     // JSON array of ID changes
    'auditable_id',
    'auditable_type'
  ];

  protected $casts = [
    'metadata' => 'array',
  ];

  // The user who performed the action
  public function user()
  {
    return $this->belongsTo(User::class);
  }

  // The parent model (Ticket, JobCard, etc.)
  public function auditable()
  {
    return $this->morphTo();
  }
}
