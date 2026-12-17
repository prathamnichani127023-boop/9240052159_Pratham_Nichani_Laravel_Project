<?php
namespace Tests\Feature;

use App\Models\{Booking, Category, Payment, Room, User};
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NewFeaturesTest extends TestCase
{
    use RefreshDatabase;

    private User $admin; private User $user; private User $other;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->admin = User::where('email', 'admin@hotel.com')->first();
        $this->user  = User::where('email', 'user@hotel.com')->first();
        $this->other = User::create(['name' => 'Other', 'email' => 'o@x.com', 'phone' => '7777777777', 'password' => bcrypt('x'), 'role' => 'user']);
    }

    private function booking(User $u, string $status = 'Pending', int $offset = 5): Booking
    {
        $room = Room::first();
        $b = Booking::create(['user_id' => $u->id, 'room_id' => $room->id, 'guest_name' => $u->name, 'contact' => '9999999999',
            'check_in' => now()->addDays($offset), 'check_out' => now()->addDays($offset + 2), 'guests' => 1, 'total_cost' => 3000, 'status' => $status]);
        Payment::create(['booking_id' => $b->id, 'amount' => 3000, 'payment_method' => 'Cash', 'payment_status' => 'Pending']);
        return $b->fresh('payment');
    }

    // ---------- charts ----------
    public function test_admin_dashboard_and_reports_render_charts_with_data(): void
    {
        $b = $this->booking($this->user);
        $b->payment->update(['payment_status' => 'Paid', 'payment_date' => now()->toDateString()]);
        $this->actingAs($this->admin)->get('/admin/dashboard')->assertOk()->assertSee('data-chart', false)->assertSee('chart.umd.min.js', false);
        $this->actingAs($this->admin)->get('/admin/reports')->assertOk()->assertSee('Revenue per day')->assertSee('data-chart', false);
        $this->actingAs($this->admin)->get('/admin/reports?from=2020-01-01&to=2030-01-01')->assertOk();
    }

    public function test_graphs_cover_last_7_days_with_values(): void
    {
        $b = $this->booking($this->user);
        $b->payment->update(['payment_status' => 'Paid', 'payment_date' => today()->toDateString()]);
        $cfg = fn ($html, $n) => json_decode(html_entity_decode(preg_match_all('/data-chart="([^"]+)"/', $html, $m) ? $m[1][$n] : '{}'), true);
        $html = $this->actingAs($this->admin)->get('/admin/dashboard')->getContent();
        $rev = $cfg($html, 0); $bk = $cfg($html, 1);
        $this->assertCount(7, $rev['labels']);
        $this->assertEquals(3000, end($rev['data']));
        $this->assertEquals(1, end($bk['data']));
        $this->assertStringNotContainsString('"type":"doughnut"', $html);
        $uh = $this->actingAs($this->user)->get('/user/dashboard')->getContent();
        $this->assertCount(7, $cfg($uh, 0)['labels']);
        $this->assertEquals(3000, end($cfg($uh, 0)['data']));
        $rh = $this->actingAs($this->admin)->get('/admin/reports')->getContent();
        $this->assertCount(7, $cfg($rh, 0)['labels']);
        $rh = $this->actingAs($this->admin)->get('/admin/reports?from=' . today()->subDays(2)->toDateString() . '&to=' . today()->toDateString())->getContent();
        $this->assertCount(3, $cfg($rh, 0)['labels']);
    }

    public function test_dashboards_render_with_no_data(): void
    {
        $this->actingAs($this->admin)->get('/admin/dashboard')->assertOk();
        $this->actingAs($this->admin)->get('/admin/reports')->assertOk();
        $this->actingAs($this->user)->get('/user/dashboard')->assertOk();
    }

    public function test_user_dashboard_chart_and_due_amount(): void
    {
        $this->booking($this->user);
        $this->actingAs($this->user)->get('/user/dashboard')->assertOk()->assertSee('data-chart', false)->assertSee('3,000.00');
    }

    // ---------- add customer ----------
    public function test_admin_can_add_customer(): void
    {
        $this->actingAs($this->admin)->get('/admin/customers/create')->assertOk();
        $this->actingAs($this->admin)->get('/admin/customers')->assertSee('Add Customer');
        $this->actingAs($this->admin)->post('/admin/customers', [
            'name' => 'New Guest', 'email' => 'new@guest.com', 'phone' => '9876543210', 'password' => 'secret123', 'password_confirmation' => 'secret123',
        ])->assertRedirect('/admin/customers');
        $c = User::where('email', 'new@guest.com')->first();
        $this->assertNotNull($c);
        $this->assertSame('user', $c->role);
        $this->assertTrue(\Hash::check('secret123', $c->password));
    }

    public function test_add_customer_validation_and_access(): void
    {
        $a = $this->actingAs($this->admin);
        $a->post('/admin/customers', ['name' => 'X', 'email' => 'user@hotel.com', 'phone' => '123', 'password' => 'short', 'password_confirmation' => 'nope'])
          ->assertSessionHasErrors(['email', 'phone', 'password']);
        $this->actingAs($this->user)->get('/admin/customers/create')->assertForbidden();
        $this->actingAs($this->user)->post('/admin/customers', [])->assertForbidden();
    }

    public function test_new_customer_can_log_in(): void
    {
        $this->actingAs($this->admin)->post('/admin/customers', ['name' => 'N', 'email' => 'n@g.com', 'phone' => '9876543210', 'password' => 'secret123', 'password_confirmation' => 'secret123']);
        auth()->logout();
        $this->post('/login', ['email' => 'n@g.com', 'password' => 'secret123'])->assertRedirect('/user/dashboard');
    }

    // ---------- payments (one click) ----------
    public function test_payments_page_and_menu(): void
    {
        $b = $this->booking($this->user);
        $this->actingAs($this->user)->get('/user/payments')->assertOk()->assertSee('Pay now')->assertSee('Payments');
        $this->actingAs($this->user)->get('/user/payments/' . $b->payment->id)->assertOk()->assertSee('Pay ₹3,000.00');
        $this->actingAs($this->user)->get('/user/bookings/' . $b->id)->assertOk()->assertSee('Pay now');
        $this->actingAs($this->user)->get('/user/bookings')->assertOk()->assertSee('>Pay<', false);
    }

    public function test_one_click_pay_marks_paid_and_confirms_booking(): void
    {
        $b = $this->booking($this->user);
        $this->actingAs($this->user)->post("/user/payments/{$b->payment->id}/pay")
            ->assertRedirect("/user/payments/{$b->payment->id}")->assertSessionHas('success');
        $p = $b->payment->fresh();
        $this->assertSame('Paid', $p->payment_status);
        $this->assertStringStartsWith('TXN', $p->transaction_id);
        $this->assertNotNull($p->payment_date);
        $this->assertEquals(3000, $p->amount);
        $this->assertSame('Confirmed', $b->fresh()->status);
        $this->actingAs($this->user)->get("/user/payments/{$p->id}")->assertSee($p->transaction_id)->assertSee('Print receipt');
    }

    public function test_cannot_pay_twice(): void
    {
        $b = $this->booking($this->user);
        $url = "/user/payments/{$b->payment->id}/pay";
        $this->actingAs($this->user)->post($url);
        $txn = $b->payment->fresh()->transaction_id;
        $this->actingAs($this->user)->post($url)->assertSessionHas('error');
        $this->assertSame($txn, $b->payment->fresh()->transaction_id);
    }

    public function test_cannot_pay_cancelled_booking(): void
    {
        $b = $this->booking($this->user, 'Cancelled');
        $this->actingAs($this->user)->post("/user/payments/{$b->payment->id}/pay")->assertSessionHas('error');
        $this->assertSame('Pending', $b->payment->fresh()->payment_status);
        $this->actingAs($this->user)->get("/user/payments/{$b->payment->id}")->assertOk()->assertDontSee('id="payForm"', false);
    }

    public function test_cannot_touch_other_users_payment_or_admin_routes(): void
    {
        $b = $this->booking($this->other);
        $this->actingAs($this->user)->get("/user/payments/{$b->payment->id}")->assertForbidden();
        $this->actingAs($this->user)->post("/user/payments/{$b->payment->id}/pay")->assertForbidden();
        $this->assertSame('Pending', $b->payment->fresh()->payment_status);
        $this->actingAs($this->admin)->get('/user/payments')->assertForbidden();
        $this->actingAs($this->user)->get('/user/payments')->assertOk()->assertDontSee('>#' . $b->id . '</a>', false);
    }

    public function test_payments_index_filter(): void
    {
        $b = $this->booking($this->user);
        $this->actingAs($this->user)->get('/user/payments?payment_status=Paid')->assertOk()->assertSee('No payments found');
        $this->actingAs($this->user)->get('/user/payments?payment_status=Pending')->assertOk()->assertDontSee('No payments found');
    }

    public function test_existing_booking_flow_still_creates_payment(): void
    {
        $room = Room::first();
        $this->actingAs($this->user)->post('/user/bookings', ['room_id' => $room->id, 'guest_name' => 'G', 'contact' => '9999999999',
            'check_in' => now()->addDays(3)->toDateString(), 'check_out' => now()->addDays(5)->toDateString(), 'guests' => 1, 'payment_method' => 'UPI'])->assertRedirect();
        $this->assertSame(1, Payment::count());
        $this->actingAs($this->admin)->get('/admin/payments')->assertOk();
    }

    // ---------- admin add booking ----------
    public function test_admin_can_open_add_booking_form(): void
    {
        $this->actingAs($this->admin)->get('/admin/bookings/create')->assertOk()->assertSee('Customer');
        $this->actingAs($this->admin)->get('/admin/bookings')->assertOk()->assertSee('Add Booking');
    }

    public function test_admin_can_create_booking_for_customer_with_payment(): void
    {
        $room = Room::first();
        $this->actingAs($this->admin)->post('/admin/bookings', [
            'user_id' => $this->user->id, 'room_id' => $room->id, 'guest_name' => 'Walk In', 'contact' => '9999999999',
            'check_in' => now()->addDays(10)->toDateString(), 'check_out' => now()->addDays(12)->toDateString(),
            'guests' => 1, 'status' => 'Confirmed', 'payment_method' => 'UPI',
        ])->assertRedirect();
        $b = Booking::where('guest_name', 'Walk In')->first();
        $this->assertNotNull($b);
        $this->assertSame($this->user->id, $b->user_id);
        $this->assertSame('Confirmed', $b->status);
        $this->assertSame('UPI', $b->payment->payment_method);
    }

    public function test_admin_add_booking_rejects_overlap_and_non_customer(): void
    {
        $existing = $this->booking($this->user, 'Confirmed', 5);
        $base = ['room_id' => $existing->room_id, 'guest_name' => 'X', 'contact' => '9999999999', 'guests' => 1,
            'status' => 'Pending', 'payment_method' => 'Cash'];
        $this->actingAs($this->admin)->post('/admin/bookings', $base + ['user_id' => $this->other->id,
            'check_in' => now()->addDays(6)->toDateString(), 'check_out' => now()->addDays(8)->toDateString()])
            ->assertSessionHasErrors('check_in');
        $this->actingAs($this->admin)->post('/admin/bookings', $base + ['user_id' => $this->admin->id,
            'check_in' => now()->addDays(20)->toDateString(), 'check_out' => now()->addDays(22)->toDateString()])
            ->assertSessionHasErrors('user_id');
    }

    public function test_regular_user_cannot_access_admin_add_booking(): void
    {
        $this->actingAs($this->user)->get('/admin/bookings/create')->assertForbidden();
    }
}
