<?php

namespace App\Http\Middleware;

use App\Support\Cart;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Membersihkan item sementara "Pesan Sekarang" (buy now).
 *
 * Item tersebut hanya boleh hidup selama customer berada di halaman keranjang
 * atau sedang menyelesaikan checkout. Begitu customer pindah halaman
 * (termasuk menekan tombol kembali / batal), item itu dibuang supaya tidak
 * tercatat sebagai riwayat di keranjang.
 */
class ClearBuyNow
{
    public function __construct(private readonly Cart $cart) {}

    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->routeIs('cart.index', 'cart.buy', 'checkout.cart')) {
            $this->cart->clearBuyNow();
        }

        return $next($request);
    }
}
