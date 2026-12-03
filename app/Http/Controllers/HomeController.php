<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\News;
use App\Models\Wishlist;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        $promoProducts = Product::where('is_promo', true)->orWhere('is_popular', true)->take(3)->get();
        $news = News::orderByDesc('id')->take(3)->get();
        $categories = Category::all();

        return view('index', compact('promoProducts', 'news', 'categories'));
    }

    public function catalog(Request $request)
    {
        $request->validate([
            'category' => 'nullable|string|max:100',
            'search' => 'nullable|string|max:100',
        ]);

        $query = Product::with('category');

        if ($request->filled('category')) {
            $query->whereHas('category', function ($categoryQuery) use ($request) {
                $categoryQuery->where('slug', $request->category);
            });
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($searchQuery) use ($search) {
                $searchQuery->where('title', 'like', "%{$search}%")
                  ->orWhere('subtitle', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $products = $query->get();
        $categories = Category::all();

        $wishlistProductIds = [];
        if (Auth::check()) {
            $wishlistProductIds = Wishlist::where('user_id', Auth::id())->pluck('product_id')->toArray();
        }

        return view('catalog', compact('products', 'categories', 'wishlistProductIds'));
    }

    public function product($slug = null)
    {
        $product = null;
        if ($slug) {
            $product = Product::with(['category', 'reviews'])->where('slug', $slug)->first();
        }

        if (!$product) {
            $product = Product::with(['category', 'reviews'])->firstOrFail();
        }

        $isWished = false;
        if (Auth::check()) {
            $isWished = Wishlist::where('user_id', Auth::id())
                ->where('product_id', $product->id)
                ->exists();
        }

        return view('product_card', compact('product', 'isWished'));
    }

    public function news()
    {
        $newsList = News::orderByDesc('id')->get();
        return view('news', compact('newsList'));
    }

    public function city(Request $request)
    {
        $allowedCities = [
            'Томск',
            'Новосибирск',
            'Кемерово',
            'Красноярск',
            'Москва',
            'Санкт-Петербург',
        ];

        if ($request->isMethod('post') && $request->filled('city')) {
            $request->validate([
                'city' => ['required', 'string', 'max:100', 'in:' . implode(',', $allowedCities)],
            ]);

            session(['selected_city' => $request->city]);
            return redirect()->back()->with('success', 'Город успешно изменён');
        }

        $currentCity = session('selected_city', 'Томск');
        return view('city', compact('currentCity'));
    }

    public function menu()
    {
        return view('menu');
    }
}
