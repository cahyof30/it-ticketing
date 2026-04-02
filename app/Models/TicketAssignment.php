<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TicketAssignment extends Model
{
    use HasFactory;
    protected $fillable = [
        'ticket_id',
        'assigned_from',
        'assigned_to',
        'assigned_at'
    ];

    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }

    public function from()
    {
        return $this->belongsTo(User::class, 'assigned_from');
    }

    public function to()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
}
