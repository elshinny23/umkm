<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomSizeAndReviewTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function banner(): Product
    {
        return Product::where('slug', 'spanduk-flexi')->firstOrFail();
    }

    // ---------------------------------------------------------------- ukuran custom

    public function test_price_is_proportional_to_area_including_decimals(): void
    {
        $p = $this->banner(); // Rp 25.000 per m²

        $this->assertSame(25000, $p->unitPrice(100, 100));   // 1 x 1
        $this->assertSame(50000, $p->unitPrice(200, 100));   // 2 x 1
        $this->assertSame(75000, $p->unitPrice(150, 200));   // 1,5 x 2
        $this->assertSame(6250, $p->unitPrice(50, 50));      // 0,5 x 0,5
        $this->assertSame(24375, $p->unitPrice(75, 130));    // 0,75 x 1,3 = 0,975 m²
    }

    public function test_non_custom_product_ignores_size(): void
    {
        $card = Product::where('slug', 'kartu-nama')->firstOrFail();

        $this->assertFalse($card->allow_custom_size);
        $this->assertSame($card->price, $card->unitPrice(500, 500));
    }

    public function test_cart_prices_custom_size_on_server_and_keeps_sizes_separate(): void
    {
        $p = $this->banner();

        // Harga/total dari browser diabaikan; koma desimal diterima.
        $this->post(route('cart.store', $p), ['quantity' => 2, 'width' => '1,5', 'height' => '2', 'price' => 1, 'total' => 1]);
        $this->post(route('cart.store', $p), ['quantity' => 1, 'width' => '2', 'height' => '1']);

        $lines = app(\App\Support\Cart::class)->lines();
        $this->assertCount(2, $lines);
        $this->assertSame(75000 * 2 + 50000, $lines->sum('line_total'));
        $this->assertSame(['1,5 × 2 m (3 m²)', '2 × 1 m (2 m²)'], $lines->pluck('size_label')->all());
    }

    public function test_custom_size_is_required_and_bounded(): void
    {
        $p = $this->banner();

        $this->post(route('cart.store', $p), ['quantity' => 1])->assertSessionHasErrors(['width', 'height']);
        $this->post(route('cart.store', $p), ['quantity' => 1, 'width' => '0.01', 'height' => '1'])->assertSessionHasErrors('width');
        $this->post(route('cart.store', $p), ['quantity' => 1, 'width' => '1', 'height' => '999'])->assertSessionHasErrors('height');
        $this->post(route('cart.store', $p), ['quantity' => 1, 'width' => '1.234', 'height' => '1'])->assertSessionHasErrors('width');
        $this->post(route('cart.store', $p), ['quantity' => 1, 'width' => 'abc', 'height' => '1'])->assertSessionHasErrors('width');
        $this->assertCount(0, app(\App\Support\Cart::class)->lines());
    }

    public function test_order_stores_size_and_unit_price(): void
    {
        $user = User::factory()->create();
        $p = $this->banner();

        $this->actingAs($user)->post(route('cart.store', $p), ['quantity' => 2, 'width' => '2', 'height' => '1']);
        $this->post(route('checkout.store'), [
            'customer_name' => 'Rina', 'customer_phone' => '081234567890',
            'delivery_method' => 'pickup', 'payment_method' => 'transfer',
        ])->assertRedirect();

        $item = \App\Models\Order::firstOrFail()->items()->firstOrFail();
        $this->assertSame(50000, (int) $item->price);
        $this->assertSame(100000, (int) $item->line_total);
        $this->assertEquals(2.0, (float) $item->width);
        $this->assertEquals(1.0, (float) $item->height);
        $this->assertStringContainsString('Ukuran 2 × 1 m', $item->spec_notes);
    }

    public function test_cart_line_can_be_resized_and_removed(): void
    {
        $p = $this->banner();
        $this->post(route('cart.store', $p), ['quantity' => 1, 'width' => '1', 'height' => '1']);
        $key = app(\App\Support\Cart::class)->lines()->first()->key;

        $this->patch(route('cart.update', $key), ['quantity' => 3, 'width' => '2', 'height' => '2'])->assertSessionHasNoErrors();
        $line = app(\App\Support\Cart::class)->lines()->first();
        $this->assertSame(100000 * 3, $line->line_total);

        $this->delete(route('cart.destroy', $line->key));
        $this->assertCount(0, app(\App\Support\Cart::class)->lines());
    }

    public function test_admin_toggles_custom_size_and_user_cannot(): void
    {
        $card = Product::where('slug', 'kartu-nama')->firstOrFail();
        $base = [
            'category_id' => $card->category_id, 'name' => $card->name, 'short_description' => $card->short_description,
            'price' => 25000, 'unit' => 'lembar', 'min_order' => 1, 'estimated_days' => 1, 'is_active' => 1,
        ];

        $this->actingAs(User::factory()->create())->put(route('admin.products.update', $card), $base + ['allow_custom_size' => 1, 'min_size' => 0.1, 'max_size' => 5])->assertForbidden();
        $this->assertFalse($card->fresh()->allow_custom_size);

        $admin = User::factory()->admin()->create();
        $this->actingAs($admin)->put(route('admin.products.update', $card), $base + ['allow_custom_size' => 1, 'min_size' => '0,5', 'max_size' => 5])->assertSessionHasNoErrors();
        $card->refresh();
        $this->assertTrue($card->allow_custom_size);
        $this->assertEquals(0.5, $card->min_size);

        $this->actingAs($admin)->put(route('admin.products.update', $card), $base + ['min_size' => 9, 'max_size' => 1])->assertSessionHasNoErrors();
        $this->assertFalse($card->fresh()->allow_custom_size); // OFF
        $this->actingAs($admin)->put(route('admin.products.update', $card), $base + ['allow_custom_size' => 1, 'min_size' => 3, 'max_size' => 1])->assertSessionHasErrors('max_size');
    }

    // ---------------------------------------------------------------- ulasan

    public function test_guest_cannot_post_review(): void
    {
        $this->post(route('reviews.store', $this->banner()), ['rating' => 5, 'body' => 'Bagus'])->assertRedirect(route('login'));
        $this->assertSame(0, Review::count());
    }

    public function test_review_uses_account_name_and_is_one_per_user(): void
    {
        $user = User::factory()->create(['name' => 'Siti Aminah']);
        $p = $this->banner();

        // user_id / nama dari form diabaikan.
        $this->actingAs($user)->post(route('reviews.store', $p), ['rating' => 5, 'body' => 'Hasil cetak tajam', 'user_id' => 999, 'name' => 'Orang Lain'])->assertSessionHasNoErrors();
        $this->post(route('reviews.store', $p), ['rating' => 4, 'body' => 'Setelah dipakai tetap bagus']);

        $this->assertSame(1, Review::count());
        $review = Review::firstOrFail();
        $this->assertSame($user->id, $review->user_id);
        $this->assertSame(4, $review->rating);

        $this->get(route('products.show', $p))->assertOk()->assertSee('Siti Aminah')->assertSee('Setelah dipakai tetap bagus');
    }

    public function test_review_validation(): void
    {
        $user = User::factory()->create();
        $p = $this->banner();

        foreach ([['rating' => 0, 'body' => 'abc'], ['rating' => 6, 'body' => 'abc'], ['body' => 'abc'], ['rating' => 5, 'body' => ''], ['rating' => 5, 'body' => 'ab']] as $payload) {
            $this->actingAs($user)->post(route('reviews.store', $p), $payload)->assertSessionHasErrors();
        }
        $this->assertSame(0, Review::count());
    }

    public function test_review_text_is_escaped(): void
    {
        $user = User::factory()->create();
        $p = $this->banner();

        $this->actingAs($user)->post(route('reviews.store', $p), ['rating' => 5, 'body' => '<script>alert(1)</script>']);

        $this->get(route('products.show', $p))->assertDontSee('<script>alert(1)</script>', false)->assertSee('&lt;script&gt;', false);
    }

    public function test_only_owner_or_admin_can_delete_and_hidden_reviews_are_not_public(): void
    {
        $owner = User::factory()->create(['name' => 'Pemilik Ulasan']);
        $other = User::factory()->create();
        $admin = User::factory()->admin()->create();
        $p = $this->banner();

        $this->actingAs($owner)->post(route('reviews.store', $p), ['rating' => 3, 'body' => 'Cukup baik']);
        $review = Review::firstOrFail();

        $this->actingAs($other)->delete(route('reviews.destroy', $review))->assertForbidden();
        $this->assertSame(1, Review::count());

        // Moderasi: user biasa 403, admin bisa menyembunyikan.
        $this->actingAs($other)->patch(route('admin.reviews.update', $review))->assertForbidden();
        $this->actingAs($admin)->get(route('admin.reviews.index'))->assertOk();
        $this->actingAs($admin)->patch(route('admin.reviews.update', $review))->assertSessionHasNoErrors();
        $this->assertFalse($review->fresh()->is_published);
        $this->actingAs($other)->get(route('products.show', $p))->assertDontSee('Pemilik Ulasan');

        $this->actingAs($owner)->delete(route('reviews.destroy', $review))->assertRedirect();
        $this->assertSame(0, Review::count());
    }

    public function test_star_component_renders_horizontally_with_correct_width(): void
    {
        $html = \Illuminate\Support\Facades\Blade::render('<x-stars :value="4.5" />');

        $this->assertStringContainsString('class="stars"', $html);
        $this->assertStringContainsString('width: 90.0%', $html);
        $this->assertSame(2, substr_count($html, '★★★★★'));

        $css = file_get_contents(public_path('css/app.css'));
        $this->assertStringContainsString('width: max-content', $css);
        $this->assertStringContainsString('align-self: flex-start', $css);
    }

    public function test_home_page_displays_testimonial_form_and_stores_submission(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('action="'.route('testimonials.store').'"', false)
            ->assertSee('Tulis Ulasan Anda');

        $this->post(route('testimonials.store'), [
            'name' => 'Budi Santoso',
            'role' => 'Pemilik Toko',
            'rating' => 4,
            'content' => 'Hasil cetak sangat memuaskan dan cepat.',
        ])->assertRedirect(route('home').'#testimoni')
            ->assertSessionHasNoErrors();

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Budi Santoso')
            ->assertSee('Pemilik Toko')
            ->assertSee('Hasil cetak sangat memuaskan dan cepat.')
            ->assertSee('Rating 4,0 dari 5')
            ->assertSee('width: 80.0%', false);
    }
}
