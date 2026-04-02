<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TicketCategory extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'description', 'priority_id'];

    public function priority()
    {
        return $this->belongsTo(Priority::class, 'priority_id');
    }
}
