<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Setting;
use App\Support\Cart;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use InvalidArgumentException;

class CartController extends Controller
{
    public function __construct(private readonly Cart $cart) {}

    /**
     * Halaman keranjang + formulir data pemesan sebelum checkout.
     */
    public function index()
    {
        $items = $this->cart->checkoutItems();

        return view('cart.index', [
            'items' => $items,
            'subtotal' => array_sum(array_column($items, 'subtotal')),
            'totalQuantity' => array_sum(array_column($items, 'quantity')),
            'bankAccounts' => $this->bankAccounts(),
        ]);
    }

    /**
     * Rekening resmi untuk opsi transfer bank, diambil dari settings.
     *
     * @return array<string, array<string, string>>
     */
    private function bankAccounts(): array
    {
        $accounts = [];
        $banks = [
            'bca' => 'BCA (Bank Central Asia)',
            'mandiri' => 'Bank Mandiri',
            'bri' => 'Bank BRI',
        ];

        foreach ($banks as $key => $name) {
            $number = Setting::get("bank_{$key}_number");

            if (empty($number)) {
                continue;
            }

            $accounts[$key] = [
                'name' => $name,
                'account_number' => $number,
                'account_holder' => Setting::get("bank_{$key}_holder", config('dcemilinyuk.brand', "D'Cemilinyuk Official")),
            ];
        }

        return $accounts;
    }

    /**
     * Data keranjang (JSON) untuk drawer di frontend.
     */
    public function data(): JsonResponse
    {
        return response()->json($this->cart->toArray());
    }

    public function add(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:99'],
        ], [
            'product_id.required' => 'Produk wajib dipilih.',
            'product_id.exists' => 'Produk yang dipilih tidak ditemukan.',
            'quantity.min' => 'Jumlah minimal 1 item.',
            'quantity.max' => 'Jumlah maksimal 99 item.',
        ]);

        try {
            $this->cart->add(
                Product::findOrFail($validated['product_id']),
                (int) ($validated['quantity'] ?? 1)
            );
        } catch (InvalidArgumentException $e) {
            return $this->errorResponse($e->getMessage());
        }

        return response()->json([
            'success' => true,
            'message' => 'Menu berhasil ditambahkan ke keranjang.',
            'cart' => $this->cart->toArray(),
        ]);
    }

    /**
     * "Pesan Sekarang" / "Pesan Best Seller": tampilkan produk di halaman
     * keranjang tanpa memasukkannya ke keranjang belanja.
     */
    public function buy(Request $request, Product $product)
    {
        $backUrl = $this->sanitizeBackUrl($request->input('back_url'));

        try {
            $this->cart->setBuyNow($product, 1, $backUrl);
        } catch (InvalidArgumentException $e) {
            $this->cart->clearBuyNow();

            return redirect()->route('cart.index')->with('error', $e->getMessage());
        }

        return redirect()->route('cart.index');
    }

    /**
     * Hanya izinkan path internal (mis. "/" dari landing page atau "/menu"
     * dari katalog lengkap) sebagai tujuan tombol Kembali.
     */
    private function sanitizeBackUrl(mixed $value): ?string
    {
        if (! is_string($value) || $value === '') {
            return null;
        }

        if (! str_starts_with($value, '/') || str_starts_with($value, '//')) {
            return null;
        }

        if (str_contains($value, '\\') || preg_match('/[\r\n]/', $value)) {
            return null;
        }

        return $value;
    }

    public function update(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:0', 'max:99'],
        ]);

        try {
            $this->cart->update(
                Product::findOrFail($validated['product_id']),
                (int) $validated['quantity']
            );
        } catch (InvalidArgumentException $e) {
            return $this->errorResponse($e->getMessage());
        }

        return response()->json([
            'success' => true,
            'message' => 'Jumlah pesanan diperbarui.',
            'cart' => $this->cart->toArray(),
        ]);
    }

    public function remove(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer'],
        ]);

        $this->cart->remove((int) $validated['product_id']);

        return response()->json([
            'success' => true,
            'message' => 'Menu dihapus dari keranjang.',
            'cart' => $this->cart->toArray(),
        ]);
    }

    private function errorResponse(string $message): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => $message,
            'cart' => $this->cart->toArray(),
        ], 422);
    }
}
