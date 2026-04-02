<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TicketSla extends Model
{
    use HasFactory;
    protected $fillable = [
        'ticket_id',
        'response_deadline',
        'resolve_deadline',
        'responded_at',
        'resolved_at',
        'is_violated'
    ];

    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }
}
