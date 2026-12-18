<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AuthTest extends TestCase
{
    private array $order = [
        'ticket_category' => 'VIP', 'quantity' => 1, 'full_name' => 'Test', 'email' => 't@example.com',
        'phone_number' => '0800', 'identity_number' => '1', 'birth_date' => '2000-01-01',
    ];

    protected function setUp(): void
    {
        parent::setUp();
        config(['services.supabase.url' => 'https://fake.test', 'services.supabase.anon_key' => 'a', 'services.supabase.service_key' => 's']);
        Http::preventStrayRequests();
        Mail::fake();
    }

    private function user(bool $admin = false): array
    {
        return ['sb_user' => ['id' => 'u1', 'email' => 't@example.com', 'is_admin' => $admin]];
    }

    public function test_guests_and_non_admins_are_blocked(): void
    {
        $this->post('/tickets/register', $this->order)->assertRedirect('/login');
        $this->get('/my-orders')->assertRedirect('/login');
        $this->get('/admin')->assertRedirect('/login');
        $this->withSession($this->user())->get('/admin')->assertForbidden();
        $this->withSession($this->user())->get('/test-email')->assertForbidden();
    }

    public function test_login_ignores_self_assigned_admin_role(): void
    {
        Http::fake(['fake.test/auth/*' => Http::response(['user' => ['id' => 'u1', 'email' => 't@example.com', 'user_metadata' => ['role' => 'admin']]])]);

        $this->post('/login', ['email' => 't@example.com', 'password' => 'secret123'])->assertRedirect('/');
        $this->assertFalse(session('sb_user')['is_admin']);
    }

    public function test_orders_are_saved_for_the_logged_in_user_or_rejected(): void
    {
        Http::fake(['*' => Http::sequence()->push('true')->push('false')->push('boom', 500)]);

        $this->withSession($this->user())->post('/tickets/register', $this->order)->assertSessionHas('success');
        Http::assertSent(fn ($r) => $r['p_user_id'] === 'u1');
        $this->withSession($this->user())->post('/tickets/register', $this->order)->assertSessionHasErrors('quantity');
        $this->withSession($this->user())->post('/tickets/register', $this->order)->assertSessionHasErrors('quantity');
    }

    public function test_my_orders_only_asks_for_own_rows(): void
    {
        Http::fake(['*' => Http::response([])]);

        $this->withSession($this->user())->get('/my-orders')->assertOk();
        Http::assertSent(fn ($r) => str_contains($r->url(), 'user_id=eq.u1'));
    }
}
