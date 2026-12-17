<?php

namespace Tests\Feature;

use App\Mail\RegistrationEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\Mailer\Exception\TransportException;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['services.supabase.url' => 'https://demo.supabase.co', 'services.supabase.key' => 'test-key']);
    }

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_a_registration_is_saved_to_supabase(): void
    {
        Mail::fake();
        Http::fake(['demo.supabase.co/*' => Http::response(null, 201)]);

        $response = $this->post(route('registrations.store'), [
            'name' => 'Ayu Ramadhani',
            'phone' => '081234567890',
            'email' => 'ayu@email.com',
            'ticket_type' => 'VIP Lounge',
            'quantity' => 2,
            'seat' => 'VIP-12, VIP-13',
        ]);

        $response->assertRedirect(route('registrations.create'));
        $response->assertSessionHas('success');
        Http::assertSent(fn (Request $request): bool => $request->url() === 'https://demo.supabase.co/rest/v1/registrations'
            && $request->hasHeader('apikey', 'test-key')
            && $request['email'] === 'ayu@email.com'
            && $request['ticket_type'] === 'VIP Lounge'
            && $request['quantity'] === 2);
        Mail::assertSent(RegistrationEmail::class, function (RegistrationEmail $mail): bool {
            return $mail->registration->email === 'ayu@email.com'
                && $mail->registration->ticket_type === 'VIP Lounge';
        });
    }

    public function test_no_email_is_sent_when_supabase_fails(): void
    {
        Mail::fake();
        Http::fake(['demo.supabase.co/*' => Http::response(['message' => 'down'], 500)]);

        $response = $this->from(route('registrations.create'))->post(route('registrations.store'), [
            'name' => 'Ayu Ramadhani',
            'phone' => '081234567890',
            'email' => 'ayu@email.com',
            'ticket_type' => 'Gold Zone',
            'quantity' => 1,
            'seat' => 'Gold · Blok G1',
        ]);

        $response->assertRedirect(route('registrations.create'));
        $response->assertSessionHas('error');
        $response->assertSessionMissing('success');
        Mail::assertNothingSent();
    }

    public function test_booking_still_succeeds_when_the_email_cannot_be_sent(): void
    {
        Http::fake(['demo.supabase.co/*' => Http::response(null, 201)]);
        Mail::shouldReceive('to')->andThrow(new TransportException('SMTP down'));

        $response = $this->post(route('registrations.store'), [
            'name' => 'Ayu Ramadhani',
            'phone' => '081234567890',
            'email' => 'ayu@email.com',
            'ticket_type' => 'VIP Lounge',
            'quantity' => 1,
            'seat' => 'VIP · Baris A',
        ]);

        $response->assertRedirect(route('registrations.create'));
        $response->assertSessionHas('success', fn (string $message): bool => str_contains($message, 'email konfirmasi gagal dikirim'));
        Http::assertSentCount(1);
    }

    public function test_no_email_is_sent_when_supabase_is_unreachable(): void
    {
        Mail::fake();
        Http::fake(['demo.supabase.co/*' => Http::failedConnection()]);

        $response = $this->from(route('registrations.create'))->post(route('registrations.store'), [
            'name' => 'Ayu Ramadhani',
            'phone' => '081234567890',
            'email' => 'ayu@email.com',
            'ticket_type' => 'Regular Seat',
            'quantity' => 1,
            'seat' => 'Tribun Timur',
        ]);

        $response->assertRedirect(route('registrations.create'));
        $response->assertSessionHas('error');
        Mail::assertNothingSent();
    }

    public function test_registration_requires_valid_data(): void
    {
        Http::fake();

        $response = $this->post(route('registrations.store'), [
            'name' => '',
            'email' => 'not-an-email',
            'ticket_type' => 'Invalid ticket',
            'quantity' => 0,
        ]);

        $response->assertSessionHasErrors([
            'name',
            'phone',
            'email',
            'ticket_type',
            'quantity',
            'seat',
        ]);
        Http::assertNothingSent();
    }
}
