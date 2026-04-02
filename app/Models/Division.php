<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Division extends Model
{
   use HasFactory;
   protected $table = 'divisions';
   protected $primaryKey = 'div_id';
    protected $fillable = ['div_name'];

    public $timestamps = false;

    public function users()
    {
        return $this->hasMany(User::class);
    }
}