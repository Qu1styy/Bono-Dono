<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Order;
use App\Models\News;
use App\Models\Promocode;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function index()
    {
        if (!Auth::check() || !Auth::user()->is_admin) {
            return redirect()->route('403');
        }

        $products = Product::with('category')->orderByDesc('id')->get();
        $orders = Order::with('items.product')->orderByDesc('id')->get();
        $news = News::orderByDesc('id')->get();
        $promocodes = Promocode::all();
        $categories = Category::all();

        return view('admin.index', compact('products', 'orders', 'news', 'promocodes', 'categories'));
    }

    public function storeProduct(Request $request)
    {
        if (!Auth::check() || !Auth::user()->is_admin) {
            return redirect()->route('403');
        }

        $request->validate([
            'title' => 'required|string|min:2|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'description' => 'required|string|min:10|max:5000',
            'subtitle' => 'nullable|string|max:255',
            'people_count' => 'nullable|string|max:100',
            'duration' => 'nullable|string|max:100',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $slug = Str::slug($request->title);
        $count = Product::where('slug', 'like', "{$slug}%")->count();
        if ($count > 0) {
            $slug .= '-' . ($count + 1);
        }

        $imagePath = 'src/img/horse.png';
        if ($request->hasFile('image')) {
            $imageDirectory = public_path('uploads/products');

            if (!File::exists($imageDirectory)) {
                File::makeDirectory($imageDirectory, 0755, true);
            }

            $image = $request->file('image');
            $imageName = Str::uuid() . '.' . $image->getClientOriginalExtension();
            $image->move($imageDirectory, $imageName);
            $imagePath = 'uploads/products/' . $imageName;
        }

        Product::create([
            'category_id' => $request->category_id,
            'title' => $request->title,
            'slug' => $slug,
            'subtitle' => $request->subtitle,
            'description' => $request->description,
            'price' => $request->price,
            'image' => $imagePath,
            'people_count' => $request->people_count,
            'duration' => $request->duration,
            'is_popular' => $request->has('is_popular'),
            'is_promo' => $request->has('is_promo'),
        ]);

        return redirect()->route('admin.index')->with('success', 'Товар успешно добавлен!');
    }

    public function deleteProduct($id)
    {
        if (!Auth::check() || !Auth::user()->is_admin) {
            return redirect()->route('403');
        }

        Product::destroy($id);
        return redirect()->route('admin.index')->with('success', 'Товар удален.');
    }

    public function storeNews(Request $request)
    {
        if (!Auth::check() || !Auth::user()->is_admin) {
            return redirect()->route('403');
        }

        $request->validate([
            'title' => 'required|string|min:2|max:255',
            'content' => 'required|string|min:10|max:10000',
        ]);

        News::create([
            'title' => $request->title,
            'content' => $request->content,
            'image' => 'src/img/news_img.png',
            'published_at' => now(),
        ]);

        return redirect()->route('admin.index')->with('success', 'Новость добавлена!');
    }

    public function deleteNews($id)
    {
        if (!Auth::check() || !Auth::user()->is_admin) {
            return redirect()->route('403');
        }

        News::destroy($id);
        return redirect()->route('admin.index')->with('success', 'Новость удалена.');
    }

    public function updateOrderStatus(Request $request, $id)
    {
        if (!Auth::check() || !Auth::user()->is_admin) {
            return redirect()->route('403');
        }

        $order = Order::findOrFail($id);
        $request->validate([
            'status' => 'required|string|in:new,processing,completed,cancelled',
        ]);
        $order->status = $request->status;
        $order->save();

        return redirect()->route('admin.index')->with('success', "Статус заказа #{$order->id} изменён на {$order->status}");
    }
}
