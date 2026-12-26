<?php

use App\Models\Appointment;
use App\Models\Complaint;
use Illuminate\Support\Facades\Artisan;

// Stopgap for staff until there is an admin panel: lists what patients have submitted.
Artisan::command('clinic:inbox', function () {
    $this->info('Appointment requests');
    $this->table(['Reference', 'Date', 'Doctor', 'Name', 'Phone', 'Status'], Appointment::orderBy('date')->get()
        ->map(fn ($a) => [$a->reference, $a->date->format('d M Y'), config("clinic.doctors.$a->doctor.name", $a->doctor), $a->name, $a->phone, $a->status]));

    $this->info('Complaints');
    $this->table(['Reference', 'Received', 'Category', 'Name', 'Phone', 'Details', 'Status'], Complaint::latest()->get()
        ->map(fn ($c) => [$c->reference, $c->created_at->format('d M Y'), Complaint::CATEGORIES[$c->category] ?? $c->category, $c->name, $c->phone, wordwrap($c->details, 50), $c->status]));
})->purpose('List appointment requests and complaints sent through the website');
