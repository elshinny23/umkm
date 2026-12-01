<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShopFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_public_pages_render_with_seeded_content(): void
    {
        foreach (['home', 'about', 'guide', 'contact', 'products.index', 'gallery', 'videos'] as $name) {
            $this->get(route($name))->assertOk();
        }
        $this->get(route('home'))->assertSee('Media Kreasi');
        $this->get(route('products.show', Product::firstOrFail()))->assertOk();
        $this->get('/halaman-tidak-ada')->assertNotFound();
    }

    public function test_checkout_requires_login_and_cart_is_kept(): void
    {
        $product = Product::where('slug', 'kartu-nama')->firstOrFail();

        $this->post(route('cart.store', $product), ['quantity' => 2])->assertRedirect();
        $this->get(route('checkout.create'))->assertRedirect(route('login'));
        $this->get(route('cart.index'))->assertOk()->assertSee($product->name);
    }

    public function test_order_total_is_computed_on_the_server(): void
    {
        $user = User::factory()->create();
        $product = Product::where('slug', 'kartu-nama')->firstOrFail();

        $this->actingAs($user)->post(route('cart.store', $product), [
            'quantity' => 3, 'price' => 1, 'total' => 1,
        ]);

        $this->post(route('checkout.store'), [
            'customer_name' => 'Rina', 'customer_phone' => '081234567890',
            'delivery_method' => 'pickup', 'payment_method' => 'transfer',
            'status' => 'completed', 'payment_status' => 'paid', 'total' => 1,
        ])->assertRedirect();

        $order = Order::with('items')->firstOrFail();
        $this->assertSame($user->id, $order->user_id);
        $this->assertSame($product->price * 3, (int) $order->total);
        $this->assertSame('pending', $order->status);
        $this->assertSame('unpaid', $order->payment_status);
        $this->assertCount(1, $order->items);
        $this->get(route('cart.index'))->assertDontSee($product->name);
    }

    public function test_delivery_order_requires_address(): void
    {
        $user = User::factory()->create();
        $product = Product::firstOrFail();

        $this->actingAs($user)->post(route('cart.store', $product), ['quantity' => $product->min_order]);
        $this->post(route('checkout.store'), [
            'customer_name' => 'Rina', 'customer_phone' => '081234567890',
            'delivery_method' => 'delivery', 'payment_method' => 'transfer',
        ])->assertSessionHasErrors('shipping_address');

        $this->assertSame(0, Order::count());
    }

    public function test_customer_can_cancel_pending_order_only(): void
    {
        $user = User::factory()->create();
        $make = fn (string $status) => Order::forceCreate([
            'code' => Order::generateCode(), 'user_id' => $user->id, 'customer_name' => 'A',
            'customer_phone' => '0812345678', 'subtotal' => 1, 'total' => 1, 'status' => $status,
        ]);
        $pending = $make('pending');
        $production = $make('production');

        $this->actingAs($user)->patch(route('orders.cancel', $pending));
        $this->actingAs($user)->patch(route('orders.cancel', $production));

        $this->assertSame('cancelled', $pending->fresh()->status);
        $this->assertSame('production', $production->fresh()->status);
    }

    public function test_footer_and_location_pages_display_shop_address_and_google_map(): void
    {
        $address = config('shop.contact.address');
        $embed = config('shop.contact.maps_embed');
        $mapsUrl = config('shop.contact.maps_url');

        $this->assertStringContainsString('Jl. Bilal No.12', $address);
        $this->assertNotEmpty($embed);
        $this->assertNotEmpty($mapsUrl);

        foreach (['home', 'about', 'contact'] as $route) {
            $response = $this->get(route($route))->assertOk();
            $response->assertSee($address)
                ->assertDontSee('Jl. Contoh Raya No. 123')
                ->assertSee($embed, false)
                ->assertSee($mapsUrl, false);
        }
    }

    public function test_checkout_and_pickup_order_show_shop_location_map(): void
    {
        $user = User::factory()->create();
        $product = Product::firstOrFail();

        $this->actingAs($user)->post(route('cart.store', $product), ['quantity' => $product->min_order]);
        $this->get(route('checkout.create'))
            ->assertOk()
            ->assertSee(config('shop.contact.address'))
            ->assertSee(config('shop.contact.maps_embed'), false);

        $pickup = Order::forceCreate([
            'code' => Order::generateCode(), 'user_id' => $user->id, 'customer_name' => 'A',
            'customer_phone' => '0812345678', 'delivery_method' => 'pickup',
            'subtotal' => 1, 'total' => 1, 'status' => 'pending',
        ]);
        $delivery = Order::forceCreate([
            'code' => Order::generateCode(), 'user_id' => $user->id, 'customer_name' => 'A',
            'customer_phone' => '0812345678', 'delivery_method' => 'delivery',
            'shipping_address' => 'Jl. Pengiriman', 'subtotal' => 1, 'total' => 1, 'status' => 'pending',
        ]);

        $this->get(route('orders.show', $pickup))
            ->assertOk()
            ->assertSee('Lokasi pengambilan')
            ->assertSee(config('shop.contact.maps_embed'), false);

        $this->get(route('orders.show', $delivery))
            ->assertOk()
            ->assertDontSee('Lokasi pengambilan');
    }
}
