<?php

namespace Tests\Feature;

use App\Models\Field;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginRedirectTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_login_always_redirects_to_landing_page(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);

        $this->withSession(['url.intended' => route('bookings.index')])
            ->post(route('login'), [
                'email' => $customer->email,
                'password' => 'password',
            ])
            ->assertRedirect(route('home'));
    }

    public function test_admin_login_always_redirects_to_admin_dashboard(): void
    {
        $admin = User::factory()->admin()->create();

        $this->withSession(['url.intended' => route('home')])
            ->post(route('login'), [
                'email' => $admin->email,
                'password' => 'password',
            ])
            ->assertRedirect(route('dashboard'));
    }

    public function test_guest_booking_draft_returns_to_the_booking_form_after_login(): void
    {
        $field = Field::factory()->create(['is_active' => true]);
        $customer = User::factory()->create(['role' => 'customer']);
        $bookingDate = now()->addDay()->toDateString();

        $this->get(route('bookings.create', ['field_id' => $field->id]))
            ->assertOk();

        $this->post(route('bookings.store'), [
            'field_id' => $field->id,
            'booking_date' => $bookingDate,
            'start_time' => '19:00',
            'duration_hours' => 2,
            'payment_method' => 'cash',
        ])
            ->assertRedirect(route('login'))
            ->assertSessionHas('booking.draft.field_id', $field->id);

        $this->post(route('login'), [
            'email' => $customer->email,
            'password' => 'password',
        ])
            ->assertRedirect(route('bookings.create'))
            ->assertSessionHas('_old_input.field_id', $field->id)
            ->assertSessionHas('_old_input.booking_date', $bookingDate);
    }

    public function test_guest_booking_draft_returns_to_the_booking_form_after_registration(): void
    {
        $field = Field::factory()->create(['is_active' => true]);
        $bookingDate = now()->addDay()->toDateString();

        $this->post(route('bookings.store'), [
            'field_id' => $field->id,
            'booking_date' => $bookingDate,
            'start_time' => '19:00',
            'duration_hours' => 2,
            'payment_method' => 'cash',
        ])->assertRedirect(route('login'));

        $this->post(route('register'), [
            'name' => 'Pemain Baru',
            'email' => 'pemain@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])
            ->assertRedirect(route('bookings.create'))
            ->assertSessionHas('_old_input.field_id', $field->id)
            ->assertSessionHas('_old_input.booking_date', $bookingDate);
    }
}
