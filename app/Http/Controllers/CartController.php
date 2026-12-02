<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Promocode;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        $items = [];
        $total = 0;

        foreach ($cart as $id => $details) {
            $items[] = (object)[
                'id' => $id,
                'title' => $details['title'],
                'subtitle' => $details['subtitle'] ?? '',
                'price' => $details['price'],
                'quantity' => $details['quantity'],
                'image' => $details['image'],
                'subtotal' => $details['price'] * $details['quantity'],
            ];
            $total += $details['price'] * $details['quantity'];
        }

        $appliedPromo = session()->get('applied_promo');
        $discountAmount = 0;

        if ($appliedPromo && $total > 0) {
            $discountAmount = round(($total * $appliedPromo['discount_percent']) / 100, 2);
        }

        $finalTotal = max(0, $total - $discountAmount);

        return view('basket', compact('items', 'total', 'discountAmount', 'finalTotal', 'appliedPromo'));
    }

    public function add(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            $cart[$id] = [
                'title' => $product->title,
                'subtitle' => $product->subtitle,
                'price' => (float)$product->price,
                'quantity' => 1,
                'image' => $product->image,
            ];
        }

        session()->put('cart', $cart);

        return redirect()->route('basket')->with('success', "«{$product->title}» добавлен в корзину!");
    }

    public function update(Request $request, $id)
    {
        $request->validate(['quantity' => 'required|integer|min:1|max:99']);
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            $qty = max(1, (int)$request->quantity);
            $cart[$id]['quantity'] = $qty;
            session()->put('cart', $cart);
        }

        return redirect()->route('basket');
    }

    public function remove($id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return redirect()->route('basket')->with('success', 'Товар удален из корзины.');
    }

    public function applyPromo(Request $request)
    {
        $request->validate(['promo_code' => 'required|string|max:50|regex:/^[A-Za-z0-9_-]+$/']);

        $code = strtoupper(trim($request->promo_code));
        $promo = Promocode::where('code', $code)->where('is_active', true)->first();

        if (!$promo) {
            return redirect()->route('basket')->with('promo_error', 'Промокод не найден или неактивен.');
        }

        if (Auth::check() && Order::where('user_id', Auth::id())
            ->where('promo_code', $promo->code)
            ->exists()) {
            return redirect()->route('basket')->with('promo_error', 'Вы уже использовали этот промокод.');
        }

        session()->put('applied_promo', [
            'code' => $promo->code,
            'discount_percent' => (float)$promo->discount_percent,
        ]);

        return redirect()->route('basket')->with('promo_success', "Промокод {$promo->code} применён: скидка {$promo->discount_percent}%!");
    }

    public function checkout(Request $request)
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('basket')->with('error', 'Ваша корзина пуста.');
        }

        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => ['required', 'string', 'max:30', 'regex:/^[0-9+()\-\s]+$/'],
            'customer_email' => 'required|email|max:255',
            'certificate_type' => 'required|string|in:electronic,gift_box',
            'delivery_address' => 'nullable|string|max:500',
            'use_bonuses' => 'nullable|boolean',
        ]);

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        $appliedPromo = session()->get('applied_promo');
        $discountAmount = 0;
        $promoCode = null;
        $promo = null;
        $bonusDiscount = 0;

        if ($appliedPromo && $total > 0) {
            // Проверяем код ещё раз: его могли использовать в другой сессии.
            $promo = Promocode::where('code', $appliedPromo['code'])
                ->where('is_active', true)
                ->first();

            if (!$promo) {
                session()->forget('applied_promo');

                return redirect()->route('basket')->with('promo_error', 'Этот промокод уже использован или больше неактивен.');
            }

            $alreadyUsed = Order::where('promo_code', $promo->code)
                ->where(function ($query) use ($request) {
                    if (Auth::check()) {
                        $query->where('user_id', Auth::id());
                    } else {
                        $query->where('customer_email', $request->customer_email);
                    }
                })
                ->exists();

            if ($alreadyUsed) {
                session()->forget('applied_promo');

                return redirect()->route('basket')->with('promo_error', 'Вы уже использовали этот промокод.');
            }

            $appliedPromo['discount_percent'] = (float) $promo->discount_percent;
            $discountAmount = round(($total * $appliedPromo['discount_percent']) / 100, 2);
            $promoCode = $promo->code;
        }

        $finalTotal = max(0, $total - $discountAmount);

        $user = Auth::user();
        if ($request->boolean('use_bonuses') && $user && $user->bonus_balance > 0) {
            $bonusDiscount = min((int) $user->bonus_balance, (int) floor($finalTotal));
            $discountAmount += $bonusDiscount;
            $finalTotal = max(0, $finalTotal - $bonusDiscount);
        }

        $order = Order::create([
            'user_id' => Auth::id(),
            'city' => session('selected_city', 'Томск'),
            'customer_name' => $request->customer_name,
            'customer_phone' => $request->customer_phone,
            'customer_email' => $request->customer_email,
            'certificate_type' => $request->certificate_type,
            'delivery_address' => $request->delivery_address,
            'promo_code' => $promoCode,
            'discount_amount' => $discountAmount,
            'total_price' => $finalTotal,
            'status' => 'new',
        ]);

        foreach ($cart as $prodId => $details) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $prodId,
                'quantity' => $details['quantity'],
                'price' => $details['price'],
            ]);
        }

        if ($bonusDiscount > 0) {
            $user->bonus_balance -= $bonusDiscount;
            $user->save();
        }

        // Add 5% bonus to user balance if logged in
        if (Auth::check()) {
            $earnedBonuses = (int)round($finalTotal * 0.05);
            $user->bonus_balance += $earnedBonuses;
            $user->save();
        }

        // Clear cart and promo
        session()->forget(['cart', 'applied_promo']);

        return redirect()->route('order.success', $order->id);
    }

    public function success($id)
    {
        $order = Order::with('items.product')->findOrFail($id);
        return view('order_success', compact('order'));
    }
}
