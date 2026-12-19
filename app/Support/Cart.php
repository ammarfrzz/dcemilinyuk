<?php

namespace App\Support;

use App\Models\Product;
use InvalidArgumentException;

/**
 * Keranjang belanja berbasis session.
 *
 * Data disimpan sebagai pasangan [product_id => quantity] di session,
 * sehingga customer bisa memilih banyak menu sekaligus sebelum checkout.
 */
class Cart
{
    private const SESSION_KEY = 'cart';

    /**
     * Item sementara dari tombol "Pesan Sekarang" / "Pesan Best Seller".
     * Item ini hanya ditampilkan di halaman keranjang dan TIDAK pernah
     * dicatat ke keranjang belanja, sehingga tidak meninggalkan riwayat
     * kalau customer membatalkan pesanan.
     */
    private const BUY_NOW_KEY = 'buy_now';

    /**
     * URL asal "Pesan Sekarang" supaya tombol Kembali di halaman keranjang
     * mengarah ke halaman tempat customer menekan tombol itu.
     */
    private const BUY_NOW_BACK_KEY = 'buy_now_back';

    /** @return array<int, int> */
    public function raw(): array
    {
        $raw = session()->get(self::SESSION_KEY, []);

        return is_array($raw) ? $raw : [];
    }

    /** @return array<int, int> */
    public function rawBuyNow(): array
    {
        $raw = session()->get(self::BUY_NOW_KEY, []);

        return is_array($raw) ? $raw : [];
    }

    /**
     * Simpan satu produk sebagai item "Pesan Sekarang" (di luar keranjang).
     *
     * @throws InvalidArgumentException
     */
    public function setBuyNow(Product $product, int $quantity = 1, ?string $backUrl = null): void
    {
        if (! $product->available || $product->stock <= 0) {
            throw new InvalidArgumentException("Produk '{$product->name}' sedang tidak tersedia.");
        }

        $quantity = max(1, min($quantity, $product->stock));

        session()->put(self::BUY_NOW_KEY, [$product->id => $quantity]);

        if ($backUrl !== null && $backUrl !== '') {
            session()->put(self::BUY_NOW_BACK_KEY, $backUrl);
        } else {
            session()->forget(self::BUY_NOW_BACK_KEY);
        }
    }

    public function buyNowBackUrl(): ?string
    {
        $url = session()->get(self::BUY_NOW_BACK_KEY);

        return is_string($url) && $url !== '' ? $url : null;
    }

    public function clearBuyNow(): void
    {
        session()->forget([self::BUY_NOW_KEY, self::BUY_NOW_BACK_KEY]);
    }

    /**
     * Tambahkan produk ke keranjang (menumpuk kalau sudah ada).
     *
     * @throws InvalidArgumentException
     */
    public function add(Product $product, int $quantity = 1): void
    {
        if (! $product->available || $product->stock <= 0) {
            throw new InvalidArgumentException("Produk '{$product->name}' sedang tidak tersedia.");
        }

        $quantity = max(1, $quantity);
        $items = $this->raw();
        $newQuantity = ($items[$product->id] ?? 0) + $quantity;

        if ($newQuantity > $product->stock) {
            throw new InvalidArgumentException("Stok '{$product->name}' hanya tersisa {$product->stock}.");
        }

        $items[$product->id] = $newQuantity;
        $this->save($items);
    }

    /**
     * Set jumlah produk. Quantity 0 atau kurang berarti hapus dari keranjang.
     *
     * @throws InvalidArgumentException
     */
    public function update(Product $product, int $quantity): void
    {
        $items = $this->raw();

        if ($quantity <= 0) {
            unset($items[$product->id]);
            $this->save($items);

            return;
        }

        if ($quantity > $product->stock) {
            throw new InvalidArgumentException("Stok '{$product->name}' hanya tersisa {$product->stock}.");
        }

        $items[$product->id] = $quantity;
        $this->save($items);
    }

    public function remove(int $productId): void
    {
        $items = $this->raw();
        unset($items[$productId]);
        $this->save($items);
    }

    public function clear(): void
    {
        session()->forget(self::SESSION_KEY);
    }

    /**
     * Baris keranjang lengkap dengan data produk terbaru dari database.
     *
     * @return array<int, array{product: Product, quantity: int, subtotal: int, formatted_subtotal: string}>
     */
    public function items(): array
    {
        $quantities = $this->raw();

        if (empty($quantities)) {
            return [];
        }

        $cleaned = $quantities;
        $rows = $this->buildRows($quantities, $cleaned);

        if ($cleaned !== $quantities) {
            $this->save($cleaned);
        }

        return $rows;
    }

    /**
     * Item yang ditampilkan & diproses di halaman keranjang: gabungan isi
     * keranjang dengan item sementara "Pesan Sekarang" (buy_now).
     *
     * @return array<int, array{product: Product, quantity: int, subtotal: int, formatted_subtotal: string}>
     */
    public function checkoutItems(): array
    {
        // Bersihkan dulu item keranjang yang sudah tidak valid.
        $this->items();

        $quantities = $this->raw();

        foreach ($this->rawBuyNow() as $productId => $quantity) {
            $quantities[$productId] = ($quantities[$productId] ?? 0) + (int) $quantity;
        }

        return empty($quantities) ? [] : $this->buildRows($quantities);
    }

    /**
     * @param  array<int, int>  $quantities
     * @param  array<int, int>|null  $cleaned
     * @return array<int, array{product: Product, quantity: int, subtotal: int, formatted_subtotal: string}>
     */
    private function buildRows(array $quantities, ?array &$cleaned = null): array
    {
        $products = Product::whereIn('id', array_keys($quantities))->get()->keyBy('id');
        $rows = [];
        $cleaned = $quantities;

        foreach ($quantities as $productId => $quantity) {
            $product = $products->get($productId);

            // Produk sudah dihapus / dinonaktifkan: buang dari keranjang.
            if (! $product || ! $product->available || $product->stock <= 0) {
                unset($cleaned[$productId]);

                continue;
            }

            // Stok bisa berubah setelah item masuk keranjang.
            $quantity = min((int) $quantity, $product->stock);

            if ($quantity <= 0) {
                unset($cleaned[$productId]);

                continue;
            }

            $rows[] = [
                'product' => $product,
                'quantity' => $quantity,
                'subtotal' => $product->price * $quantity,
                'formatted_subtotal' => 'Rp '.number_format($product->price * $quantity, 0, ',', '.'),
            ];
        }

        return $rows;
    }

    public function count(): int
    {
        // Hitung dari baris keranjang yang masih valid, supaya badge di navbar
        // tidak menampilkan produk yang sudah dihapus / stoknya habis.
        return array_sum(array_column($this->items(), 'quantity'));
    }

    public function subtotal(): int
    {
        return array_sum(array_column($this->items(), 'subtotal'));
    }

    public function isEmpty(): bool
    {
        return $this->count() === 0;
    }

    /**
     * Payload JSON untuk drawer keranjang di frontend.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $items = array_map(function (array $row) {
            /** @var Product $product */
            $product = $row['product'];

            return [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'formatted_price' => $product->formatted_price,
                'quantity' => $row['quantity'],
                'subtotal' => $row['subtotal'],
                'formatted_subtotal' => $row['formatted_subtotal'],
                'image' => $product->image_url,
                'category' => $product->display_category,
                'stock' => $product->stock,
            ];
        }, $this->items());

        $subtotal = array_sum(array_column($items, 'subtotal'));

        return [
            'items' => $items,
            'count' => array_sum(array_column($items, 'quantity')),
            'subtotal' => $subtotal,
            'formatted_subtotal' => 'Rp '.number_format($subtotal, 0, ',', '.'),
        ];
    }

    /** @param array<int, int> $items */
    private function save(array $items): void
    {
        session()->put(self::SESSION_KEY, array_filter($items, fn ($quantity) => (int) $quantity > 0));
    }
}
