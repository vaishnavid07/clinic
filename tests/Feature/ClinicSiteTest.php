<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\Complaint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class ClinicSiteTest extends TestCase
{
    use RefreshDatabase;

    public function test_every_page_loads(): void
    {
        $pages = collect(Route::getRoutes())->filter(fn ($r) => $r->getName() && $r->getActionMethod() === 'show');
        $this->assertCount(16, $pages);
        foreach ($pages as $route) {
            $this->get(route($route->getName()))->assertOk()->assertSee('Sample website');
        }
    }

    public function test_rates_and_rights_are_complete_in_all_three_languages(): void
    {
        foreach (['en', 'hi', 'mr'] as $lang) {
            $rates = $this->get(route('rates', ['lang' => $lang]))->assertOk();
            foreach (config('clinic.rates') as $group) {
                foreach ($group['items'] as $item) {
                    $rates->assertSee($item[$lang])->assertSee('₹'.number_format($item['amount']));
                }
            }
            $rights = $this->get(route('rights', ['lang' => $lang]))->assertOk();
            foreach (config('clinic.rights') as $right) {
                $rights->assertSee($right[$lang]);
            }
        }
        $this->assertCount(11, config('clinic.rights'));
        $this->get('/rates?lang[]=x')->assertOk();
    }

    public function test_doctor_credentials_are_shown(): void
    {
        $page = $this->get(route('doctors'));
        foreach (config('clinic.doctors') as $doctor) {
            $page->assertSee([$doctor['name'], $doctor['qualifications'], $doctor['registration']]);
        }
    }

    public function test_visit_request_is_saved_with_a_clean_phone_number(): void
    {
        $data = ['name' => 'Test', 'phone' => '+91 98765-43210', 'doctor' => 'general', 'date' => Carbon::parse('next monday')->toDateString(), 'consent' => '1'];
        $this->post(route('appointment.store'), $data)->assertRedirect(route('appointment'))->assertSessionHas('reference');
        $this->assertSame('9876543210', Appointment::sole()->phone);
        $this->artisan('clinic:inbox')->assertSuccessful();
    }

    public function test_visit_request_rejects_bad_input(): void
    {
        $sunday = Carbon::parse('next sunday')->toDateString();
        $this->post(route('appointment.store'), ['name' => 'T', 'phone' => '12345', 'doctor' => 'general', 'date' => $sunday])
            ->assertSessionHasErrors(['phone', 'date', 'consent']);
        $this->post(route('appointment.store'), ['doctor' => ['x'], 'phone' => ['x'], 'date' => $sunday])->assertSessionHasErrors(['doctor', 'phone']);
        $this->get(route('appointment'))
            ->assertOk()
            ->assertSee('Check the highlighted fields')
            ->assertSee('href="#phone"', false)
            ->assertSee('href="#doctor"', false);
        $this->assertSame(0, Appointment::count());
    }

    public function test_complaint_is_saved_encrypted_with_a_reference(): void
    {
        $this->post(route('grievance.store'), ['name' => 'Test', 'phone' => '9876543210', 'category' => 'billing', 'details' => 'The bill had an extra item.', 'consent' => '1'])
            ->assertSessionHas('reference');
        $this->assertSame('The bill had an extra item.', Complaint::sole()->details);
        $this->assertStringNotContainsString('extra item', DB::table('complaints')->value('details'));
    }

    public function test_demo_notice_and_noindex_go_away_when_demo_is_off(): void
    {
        config(['clinic.demo' => false]);
        $this->get('/')->assertDontSee('Sample website')->assertDontSee('noindex');
    }
}
