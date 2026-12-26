<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Complaint extends Model
{
    public const CATEGORIES = [
        'billing' => 'Charges or billing',
        'records' => 'Medical records or discharge card',
        'consent' => 'Consent or information given',
        'privacy' => 'Privacy or dignity',
        'discrimination' => 'Unequal treatment',
        'other' => 'Something else',
    ];

    protected $fillable = ['reference', 'name', 'phone', 'category', 'visit_date', 'details'];

    // Complaints can describe someone's health, so the text is encrypted at rest.
    protected $casts = ['visit_date' => 'date', 'details' => 'encrypted'];
}
