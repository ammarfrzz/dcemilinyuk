<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BuyNowTest extends TestCase
{
    use RefreshDatabase;

    private function product(string $name = 'Risol Mayo', int $price = 3000, int $stock = 50): Product
    {
        return Product::factory()->create([
            'name' => $name,
            'price' => $price,
            'stock' => $stock,
            'available' => true,
        ]);
    }

    public function test_buy_now_shows_item_on_cart_page_without_adding_to_cart(): void
    {
        $product = $this->product();

        $this->post(route('cart.buy', $product))
            ->assertRedirect(route('cart.index'));

        // Item "Pesan Sekarang" tidak masuk keranjang belanja.
        $this->assertEmpty(session('cart'));
        $this->assertNotEmpty(session('buy_now'));

        $this->get(route('cart.index'))
            ->assertOk()
            ->assertSee('Risol Mayo')
            // Tanpa back_url, tombol Kembali jatuh ke katalog lengkap.
            ->assertSee('href="'.route('menu').'" class="btn-checkout-back"', false);
    }

    public function test_back_button_returns_to_landing_page_when_buy_now_started_there(): void
    {
        $product = $this->product();

        $this->post(route('cart.buy', $product), ['back_url' => '/#products'])
            ->assertRedirect(route('cart.index'));

        $this->get(route('cart.index'))
            ->assertOk()
            ->assertSee('href="/#products" class="btn-checkout-back"', false);
    }

    public function test_back_button_returns_to_full_catalog_when_buy_now_started_there(): void
    {
        $product = $this->product();

        $this->post(route('cart.buy', $product), ['back_url' => '/menu#products'])
            ->assertRedirect(route('cart.index'));

        $this->get(route('cart.index'))
            ->assertOk()
            ->assertSee('href="/menu#products" class="btn-checkout-back"', false);
    }

    public function test_back_url_outside_the_site_is_ignored(): void
    {
        $product = $this->product();

        $this->post(route('cart.buy', $product), ['back_url' => 'https://evil.example/phish'])
            ->assertRedirect(route('cart.index'));

        $this->assertNull(session('buy_now_back'));

        $this->get(route('cart.index'))
            ->assertOk()
            ->assertSee('href="'.route('menu').'" class="btn-checkout-back"', false);
    }

    public function test_buy_now_is_cleared_when_customer_leaves_cart_page(): void
    {
        $product = $this->product();

        $this->post(route('cart.buy', $product));
        $this->assertNotEmpty(session('buy_now'));

        // Menekan tombol kembali (menuju halaman menu/beranda) membersihkan item sementara.
        $this->get(route('menu'))->assertOk();

        $this->assertNull(session('buy_now'));
        $this->assertNull(session('buy_now_back'));
        $this->assertEmpty(session('cart'));

        $this->get(route('cart.index'))
            ->assertOk()
            ->assertSee('Keranjangmu masih kosong');
    }

    public function test_buy_now_item_is_included_when_checking_out(): void
    {
        $product = $this->product();

        $this->post(route('cart.buy', $product));

        $this->post(route('checkout.cart'), [
            'customer_name' => 'Budi Santoso',
            'customer_phone' => '081234567890',
            'customer_email' => 'budi@example.com',
            'shipping_address' => 'Jl. Merdeka No. 10',
            'payment_method' => 'bca',
        ])->assertRedirect();

        $order = Order::with('items')->firstOrFail();

        $this->assertSame('Risol Mayo', $order->items->first()->product_name);
        $this->assertSame(1, $order->items_count);
        $this->assertNull(session('buy_now'));
        $this->assertEmpty(session('cart'));
    }
}
