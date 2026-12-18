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
        $this->withSession(['supabase' => ['access_token' => 'user-token', 'email' => 'ayu@email.com', 'name' => 'Ayu Ramadhani']]);
    }

    /**
     * Fake Supabase: the logged-in user's token is valid, and the bookings table answers with $bookingsResponse.
     */
    private function fakeSupabase(mixed $bookingsResponse = null): void
    {
        Http::fake([
            'demo.supabase.co/auth/v1/user' => Http::response(['email' => 'ayu@email.com']),
            'demo.supabase.co/rest/*' => $bookingsResponse ?? Http::response(null, 201),
        ]);
    }

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $this->fakeSupabase();

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Masuk sebagai ayu@email.com');
    }

    public function test_a_registration_is_saved_to_supabase(): void
    {
        Mail::fake();
        $this->fakeSupabase();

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
            && $request->hasHeader('Authorization', 'Bearer user-token')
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
        $this->fakeSupabase(Http::response(['message' => 'down'], 500));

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
        $this->fakeSupabase();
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
        Http::assertSent(fn (Request $request): bool => str_contains($request->url(), '/rest/v1/registrations'));
    }

    public function test_no_email_is_sent_when_supabase_is_unreachable(): void
    {
        Mail::fake();
        $this->fakeSupabase(Http::failedConnection());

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
        $this->fakeSupabase();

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
        Http::assertNotSent(fn (Request $request): bool => str_contains($request->url(), '/rest/v1/registrations'));
    }

    public function test_guests_are_sent_to_the_login_page(): void
    {
        Http::fake();
        $this->flushSession();

        $this->get('/')->assertRedirect(route('login'));
        $this->post(route('registrations.store'))->assertRedirect(route('login'));
        Http::assertNothingSent();
    }

    public function test_an_expired_token_logs_the_user_out(): void
    {
        Http::fake(['demo.supabase.co/auth/v1/user' => Http::response(['error_code' => 'bad_jwt'], 403)]);

        $response = $this->get('/');

        $response->assertRedirect(route('login'));
        $response->assertSessionMissing('supabase');
    }

    public function test_a_user_can_log_in_with_supabase(): void
    {
        $this->flushSession();
        Http::fake(['demo.supabase.co/auth/v1/token*' => Http::response([
            'access_token' => 'fresh-token',
            'user' => ['email' => 'ayu@email.com', 'user_metadata' => ['display_name' => 'Ayu Ramadhani']],
        ])]);

        $response = $this->post(route('login.store'), ['email' => 'ayu@email.com', 'password' => 'rahasia123']);

        $response->assertRedirect(route('registrations.create'));
        $response->assertSessionHas('supabase.access_token', 'fresh-token');
        $response->assertSessionHas('supabase.name', 'Ayu Ramadhani');
        Http::assertSent(fn (Request $request): bool => $request->url() === 'https://demo.supabase.co/auth/v1/token?grant_type=password'
            && $request['email'] === 'ayu@email.com'
            && $request['password'] === 'rahasia123');
    }

    public function test_a_wrong_password_shows_an_error(): void
    {
        $this->flushSession();
        Http::fake(['demo.supabase.co/*' => Http::response(['error_code' => 'invalid_credentials'], 400)]);

        $response = $this->from(route('login'))->post(route('login.store'), ['email' => 'ayu@email.com', 'password' => 'salah']);

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('error', 'Email atau password salah.');
        $response->assertSessionMissing('supabase');
    }

    public function test_a_visitor_can_register_with_supabase(): void
    {
        $this->flushSession();
        Http::fake(['demo.supabase.co/*' => Http::response(['id' => 'new-user'])]);

        $response = $this->post(route('register.store'), [
            'name' => 'Ayu Ramadhani',
            'email' => 'ayu@email.com',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('success');
        Http::assertSent(fn (Request $request): bool => str_starts_with($request->url(), 'https://demo.supabase.co/auth/v1/signup?redirect_to=')
            && $request['data'] === ['display_name' => 'Ayu Ramadhani']);
    }

    public function test_logging_out_clears_the_session(): void
    {
        Http::fake();

        $response = $this->post(route('logout'));

        $response->assertRedirect(route('login'));
        $response->assertSessionMissing('supabase');
        Http::assertSent(fn (Request $request): bool => $request->url() === 'https://demo.supabase.co/auth/v1/logout'
            && $request->hasHeader('Authorization', 'Bearer user-token'));
    }
}
