<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $categoryCode = $request->query('kategori');
        $categories = $this->getActiveCategories();

        // Validasi kategori dari query string (jika tidak ada / tidak valid, tampilkan semua).
        $selectedCategory = $categoryCode && $categories->contains('code', strtoupper($categoryCode))
            ? strtoupper($categoryCode)
            : null;

        return view('home', [
            // Grid produk dengan tab filter kategori (mirip Products.tsx)
            'products' => Product::available()
                ->with('categoryInfo:id,name,code,icon')
                ->category($selectedCategory)
                ->orderBy('category')
                ->orderBy('name')
                ->get(),

            // Best seller untuk section Featured (8 teratas berdasarkan sold)
            'bestSellers' => Product::bestSellers(),

            // Best seller per kategori (dipakai di section Kategori & Best Seller)
            'categoryBestSellers' => Product::available()
                ->orderByDesc('sold')
                ->orderByDesc('rating')
                ->get()
                ->unique('category')
                ->keyBy('category'),

            // Metadata kategori untuk tab filter & section Categories
            'categories' => $categories,

            // Produk MINUMAN untuk section SpecialtyDrinks (menu signature)
            'minumanProducts' => Product::available()
                ->where('category', Product::CATEGORY_MINUMAN)
                ->orderByDesc('sold')
                ->get(),

            'selectedCategory' => $selectedCategory,
            'storeSettings' => [
                'brand_name' => Setting::get('brand_name', config('dcemilinyuk.brand')),
                'brand_tagline' => Setting::get('brand_tagline'),
                'wa_number' => Setting::get('wa_number', config('dcemilinyuk.wa_number')),
                'support_email' => Setting::get('support_email'),
                'support_address' => Setting::get('support_address'),
            ],
        ]);
    }

    public function about()
    {
        return view('pages.about', [
            'categories' => $this->getActiveCategories(),
            'productCount' => Product::available()->count(),
        ]);
    }

    public function whyUs()
    {
        return view('pages.why-us');
    }

    public function menu()
    {
        return view('pages.menu', [
            'products' => Product::available()
                ->with('categoryInfo:id,name,code,icon')
                ->orderBy('category')
                ->orderBy('name')
                ->get(),
            'categories' => $this->getActiveCategories(),
            'fullCatalog' => true,
        ]);
    }

    public function gallery()
    {
        return view('pages.gallery');
    }

    public function faq()
    {
        return view('pages.faq', [
            'categories' => $this->getActiveCategories(),
        ]);
    }

    public function terms()
    {
        return view('pages.terms', [
            'categories' => $this->getActiveCategories(),
        ]);
    }

    /**
     * Ambil daftar kategori aktif dari DB, atau fallback ke config Product::CATEGORIES.
     */
    private function getActiveCategories()
    {
        $categories = Category::active()->ordered()->get();

        if ($categories->isEmpty()) {
            $categories = collect(Product::CATEGORIES)
                ->map(function ($meta, $code) {
                    $category = new Category([
                        'name' => $meta['name'],
                        'icon' => $meta['icon'],
                        'image_path' => $meta['image'],
                        'description' => $meta['description'],
                        'is_active' => true,
                    ]);

                    // code & slug tidak ada di $fillable, jadi diisi eksplisit
                    $category->forceFill([
                        'code' => $code,
                        'slug' => Str::slug($meta['name']),
                    ]);

                    return $category;
                })
                ->values();
        }

        return $categories;
    }
}