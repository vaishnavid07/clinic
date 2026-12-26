<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Complaint;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PatientRequestController extends Controller
{
    public function appointment(Request $request)
    {
        $this->normalisePhone($request);
        $doctors = config('clinic.doctors');

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'regex:/^[6-9]\d{9}$/'],
            'doctor' => ['required', Rule::in(array_keys($doctors))],
            'date' => ['bail', 'required', 'date_format:Y-m-d', 'after_or_equal:today', 'before_or_equal:+60 days',
                function (string $attribute, mixed $value, Closure $fail) use ($request, $doctors) {
                    $doctor = is_string($request->doctor) ? ($doctors[$request->doctor] ?? null) : null;
                    if ($doctor && ! in_array(Carbon::parse($value)->isoWeekday(), $doctor['days'])) {
                        $fail($doctor['name'].' does not see patients on that day. Choose another date.');
                    }
                }],
            'consent' => ['accepted'],
        ], $this->messages());

        $appointment = Appointment::create([...$data, 'reference' => $this->reference('APT')]);

        return to_route('appointment')->with('reference', $appointment->reference);
    }

    public function complaint(Request $request)
    {
        $this->normalisePhone($request);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'regex:/^[6-9]\d{9}$/'],
            'category' => ['required', Rule::in(array_keys(Complaint::CATEGORIES))],
            'visit_date' => ['nullable', 'date_format:Y-m-d', 'before_or_equal:today'],
            'details' => ['required', 'string', 'min:10', 'max:3000'],
            'consent' => ['accepted'],
        ], $this->messages());

        $complaint = Complaint::create([...$data, 'reference' => $this->reference('GRV')]);

        return to_route('grievance')->with('reference', $complaint->reference);
    }

    /** Accept "+91 98765 43210", "098765-43210" and similar as a plain 10-digit number. */
    private function normalisePhone(Request $request): void
    {
        if (is_string($request->phone)) {
            $digits = preg_replace('/\D/', '', $request->phone);
            $request->merge(['phone' => preg_replace('/^(?:91|0)(?=\d{10}$)/', '', $digits)]);
        }
    }

    private function reference(string $prefix): string
    {
        return $prefix.'-'.now()->format('ymd').'-'.Str::upper(Str::random(6));
    }

    private function messages(): array
    {
        return [
            'phone.regex' => 'Enter a 10-digit Indian mobile number.',
            'date.after_or_equal' => 'Choose today or a later date.',
            'date.before_or_equal' => 'Choose a date within the next 60 days.',
            'visit_date.before_or_equal' => 'The visit date cannot be in the future.',
            'details.min' => 'Tell us a little more about what happened.',
            'consent.accepted' => 'We need your consent to use these details to respond.',
        ];
    }
}
