<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Ticket extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'ticket_code',
        'user_id',
        'department_id',
        'priority_id',
        'status_id',
        'assigned_to',
        'title',
        'description',
        'due_date',
    ];

    protected static function booted()
    {
        static::creating(function ($ticket) {
            $ticket->ticket_code = 'TCK-'.now()->format('Ymd').'-'.strtoupper(uniqid());
        });
    }

    protected $casts = [
        'due_date' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function assignedTo()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function priority()
    {
        return $this->belongsTo(Priority::class);
    }

    public function status()
    {
        return $this->belongsTo(TicketStatus::class, 'status_id');
    }

    public function comments()
    {
        return $this->hasMany(TicketComment::class);
    }

    public function attachments()
    {
        return $this->hasMany(TicketAttachment::class);
    }

    public function assignments()
    {
        return $this->hasMany(TicketAssignment::class);
    }

    public function activities()
    {
        return $this->hasMany(TicketActivity::class);
    }

    public function sla()
    {
        return $this->hasOne(TicketSla::class);
    }
}
