<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Memastikan akun user biasa TIDAK PERNAH bisa masuk dashboard admin.
 */
class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    private function adminGetUrls(Order $order): array
    {
        return [
            route('admin.dashboard'),
            route('admin.products.index'),
            route('admin.products.create'),
            route('admin.categories.index'),
            route('admin.gallery.index'),
            route('admin.videos.index'),
            route('admin.orders.index'),
            route('admin.orders.show', $order),
            route('admin.orders.invoice', $order),
            route('admin.messages.index'),
            route('admin.users.index'),
        ];
    }

    private function order(User $owner): Order
    {
        return Order::create([
            'code' => Order::generateCode(), 'user_id' => $owner->id,
            'customer_name' => 'Budi', 'customer_phone' => '081234567890',
            'subtotal' => 10000, 'total' => 10000,
        ]);
    }

    public function test_guest_is_redirected_to_login_for_every_admin_page(): void
    {
        $order = $this->order(User::factory()->create());

        foreach ($this->adminGetUrls($order) as $url) {
            $this->get($url)->assertRedirect(route('login'));
        }
    }

    public function test_regular_user_gets_403_on_every_admin_page(): void
    {
        $user = User::factory()->create();
        $order = $this->order($user);

        foreach ($this->adminGetUrls($order) as $url) {
            $this->actingAs($user)->get($url)->assertForbidden();
        }
    }

    public function test_regular_user_cannot_run_admin_write_actions(): void
    {
        $user = User::factory()->create();
        $order = $this->order($user);

        $this->actingAs($user)->put(route('admin.orders.update', $order), [
            'status' => 'completed', 'payment_status' => 'paid', 'shipping_cost' => 0,
        ])->assertForbidden();

        $this->actingAs($user)->post(route('admin.products.store'), ['name' => 'X'])->assertForbidden();

        $order->refresh();
        $this->assertSame('pending', $order->status);
        $this->assertSame('unpaid', $order->payment_status);
    }

    public function test_admin_can_open_admin_pages_and_update_order(): void
    {
        $admin = User::factory()->admin()->create();
        $order = $this->order(User::factory()->create());

        foreach ($this->adminGetUrls($order) as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }

        $this->actingAs($admin)->put(route('admin.orders.update', $order), [
            'status' => 'confirmed', 'payment_status' => 'paid', 'shipping_cost' => 5000,
        ])->assertSessionHasNoErrors();

        $order->refresh();
        $this->assertSame('confirmed', $order->status);
        $this->assertSame(15000, (int) $order->total);
    }

    public function test_registration_ignores_a_forged_role_field(): void
    {
        $this->post(route('register'), [
            'name' => 'Penyusup', 'email' => 'x@example.com',
            'password' => 'password123', 'password_confirmation' => 'password123',
            'role' => 'admin', 'is_admin' => 1,
        ]);

        $user = User::where('email', 'x@example.com')->firstOrFail();
        $this->assertFalse($user->isAdmin());
        $this->actingAs($user)->get(route('admin.dashboard'))->assertForbidden();
    }

    public function test_profile_update_cannot_promote_user_to_admin(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->put(route('account.update'), [
            'name' => 'Baru', 'email' => $user->email, 'role' => 'admin',
        ]);

        $this->assertFalse($user->fresh()->isAdmin());
    }

    public function test_login_redirects_by_role_and_hides_admin_link_from_users(): void
    {
        $user = User::factory()->create(['email' => 'u@example.com']);
        $admin = User::factory()->admin()->create(['email' => 'a@example.com']);

        $this->post(route('login'), ['email' => 'u@example.com', 'password' => 'password'])
            ->assertRedirect(route('home'));
        $this->get(route('home'))->assertDontSee(route('admin.dashboard'));
        $this->post(route('logout'));

        $this->post(route('login'), ['email' => 'a@example.com', 'password' => 'password'])
            ->assertRedirect(route('admin.dashboard'));
        $this->get(route('home'))->assertSee(route('admin.dashboard'));
    }

    public function test_user_cannot_see_another_users_order_or_files(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $order = $this->order($owner);

        $this->actingAs($other)->get(route('orders.show', $order))->assertNotFound();
        $this->actingAs($other)->patch(route('orders.cancel', $order))->assertNotFound();
        $this->actingAs($other)->get(route('orders.download', [$order, 'design']))->assertNotFound();
        $this->actingAs($owner)->get(route('orders.show', $order))->assertOk();
    }
}
