<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Order;
use App\Models\News;
use App\Models\Promocode;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->orderByDesc('id')->get();
        $orders = Order::with('items.product')->orderByDesc('id')->get();
        $news = News::orderByDesc('id')->get();
        $promocodes = Promocode::all();
        $categories = Category::all();

        return view('admin.index', compact('products', 'orders', 'news', 'promocodes', 'categories'));
    }

    public function storeProduct(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|min:2|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'description' => 'required|string|min:10|max:5000',
            'subtitle' => 'nullable|string|max:255',
            'people_count' => 'nullable|string|max:100',
            'duration' => 'nullable|string|max:100',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $slug = Str::slug($data['title']);
        $matchingSlugs = Product::where('slug', 'like', $slug . '%')->count();
        if ($matchingSlugs > 0) {
            $slug = $slug . '-' . ($matchingSlugs + 1);
        }

        $imagePath = 'src/img/horse.png';
        if ($request->hasFile('image')) {
            $imageDirectory = public_path('uploads/products');

            File::ensureDirectoryExists($imageDirectory);

            $image = $request->file('image');
            $imageName = Str::uuid() . '.' . $image->getClientOriginalExtension();
            $image->move($imageDirectory, $imageName);
            $imagePath = 'uploads/products/' . $imageName;
        }

        Product::create([
            'category_id' => $data['category_id'],
            'title' => $data['title'],
            'slug' => $slug,
            'subtitle' => $data['subtitle'] ?? null,
            'description' => $data['description'],
            'price' => $data['price'],
            'image' => $imagePath,
            'people_count' => $data['people_count'] ?? null,
            'duration' => $data['duration'] ?? null,
            'is_popular' => $request->has('is_popular'),
            'is_promo' => $request->has('is_promo'),
        ]);

        return redirect()->route('admin.index')->with('success', 'Товар успешно добавлен!');
    }

    public function deleteProduct($id)
    {
        Product::destroy($id);
        return redirect()->route('admin.index')->with('success', 'Товар удален.');
    }

    public function storeNews(Request $request)
    {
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
        News::destroy($id);
        return redirect()->route('admin.index')->with('success', 'Новость удалена.');
    }

    public function updateOrderStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $request->validate([
            'status' => 'required|string|in:new,processing,completed,cancelled',
        ]);
        $order->status = $request->status;
        $order->save();

        return redirect()->route('admin.index')->with('success', "Статус заказа #{$order->id} изменён на {$order->status}");
    }
}
