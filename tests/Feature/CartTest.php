<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartTest extends TestCase
{
    use RefreshDatabase;

    private function product(string $name, int $price, int $stock = 50): Product
    {
        return Product::factory()->create([
            'name' => $name,
            'price' => $price,
            'stock' => $stock,
            'available' => true,
        ]);
    }

    /** @return array<string, mixed> */
    private function customerPayload(): array
    {
        return [
            'customer_name' => 'Budi Santoso',
            'customer_phone' => '081234567890',
            'customer_email' => 'budi@example.com',
            'shipping_address' => 'Jl. Merdeka No. 10',
        ];
    }

    public function test_can_add_multiple_products_to_cart(): void
    {
        $risol = $this->product('Risol Mayo', 3000);
        $kopi = $this->product('Kopi Susu', 5000);

        $this->postJson(route('cart.add'), ['product_id' => $risol->id, 'quantity' => 2])
            ->assertOk()
            ->assertJsonPath('cart.count', 2);

        $this->postJson(route('cart.add'), ['product_id' => $kopi->id])
            ->assertOk()
            ->assertJsonPath('cart.count', 3)
            ->assertJsonCount(2, 'cart.items')
            ->assertJsonPath('cart.items.0.name', 'Risol Mayo')
            ->assertJsonPath('cart.items.0.quantity', 2)
            ->assertJsonPath('cart.items.1.name', 'Kopi Susu')
            ->assertJsonPath('cart.formatted_subtotal', 'Rp 11.000');
    }

    public function test_cart_page_renders_items(): void
    {
        $risol = $this->product('Risol Mayo', 3000);
        $kopi = $this->product('Kopi Susu', 5000);

        $this->withSession(['cart' => [$risol->id => 2, $kopi->id => 1]])
            ->get(route('cart.index'))
            ->assertOk()
            ->assertSee('Risol Mayo')
            ->assertSee('Kopi Susu')
            ->assertSee('Rp 11.000');
    }

    public function test_checkout_from_cart_creates_one_order_with_all_items(): void
    {
        $risol = $this->product('Risol Mayo', 3000);
        $kopi = $this->product('Kopi Susu', 5000);

        $this->withSession(['cart' => [$risol->id => 2, $kopi->id => 1]])
            ->post(route('checkout.cart'), $this->customerPayload())
            ->assertRedirect();

        $order = Order::with('items')->firstOrFail();

        $this->assertCount(2, $order->items);
        $this->assertSame(3, $order->items_count);
        // 2 x 3.000 + 1 x 5.000 + 10.000 ongkir + 1.000 layanan
        $this->assertSame(22000, $order->total_amount);
        $this->assertSame('Risol Mayo +1 lainnya', $order->product_name);
        $this->assertSame(11000, $order->subtotal);

        $this->assertEmpty(session('cart'));
    }

    public function test_update_item_quantity_recalculates_totals(): void
    {
        $risol = $this->product('Risol Mayo', 3000);
        $kopi = $this->product('Kopi Susu', 5000);

        $this->withSession(['cart' => [$risol->id => 2, $kopi->id => 1]])
            ->post(route('checkout.cart'), $this->customerPayload());

        $order = Order::firstOrFail();

        $this->putJson(
            route('checkout.item.update', ['order_number' => $order->order_number, 'product' => $risol->id]),
            ['quantity' => 3]
        )
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('summary_qty', 4)
            ->assertJsonPath('item_subtotal', 'Rp 9.000')
            ->assertJsonPath('formatted_subtotal', 'Rp 14.000')
            ->assertJsonPath('formatted_total', 'Rp 25.000');
    }

    public function test_cart_cannot_exceed_available_stock(): void
    {
        $risol = $this->product('Risol Mayo', 3000, stock: 2);

        $this->postJson(route('cart.add'), ['product_id' => $risol->id, 'quantity' => 3])
            ->assertStatus(422)
            ->assertJsonPath('success', false);
    }
}
