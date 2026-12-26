<?php

use App\Http\Controllers\PageController;
use App\Http\Controllers\PatientRequestController;
use Illuminate\Support\Facades\Route;

// Each route name is also the view name in resources/views/pages.
foreach ([
    'home' => '/',
    'about' => '/about',
    'services' => '/services',
    'doctors' => '/doctors',
    'rates' => '/rates',
    'rights' => '/patient-rights',
    'billing' => '/estimates-and-billing',
    'records' => '/medical-records',
    'emergency' => '/emergency-care',
    'registration' => '/registration',
    'grievance' => '/complaints',
    'statutory' => '/statutory-information',
    'appointment' => '/appointment',
    'contact' => '/contact',
    'privacy' => '/privacy',
    'terms' => '/terms',
] as $name => $path) {
    Route::get($path, [PageController::class, 'show'])->name($name);
}

Route::middleware('throttle:10,1')->group(function () {
    Route::post('/appointment', [PatientRequestController::class, 'appointment'])->name('appointment.store');
    Route::post('/complaints', [PatientRequestController::class, 'complaint'])->name('grievance.store');
});
