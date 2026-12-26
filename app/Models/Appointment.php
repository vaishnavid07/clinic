<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $fillable = ['reference', 'name', 'phone', 'doctor', 'date'];

    protected $casts = ['date' => 'date'];
}
