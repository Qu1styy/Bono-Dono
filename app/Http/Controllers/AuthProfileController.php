<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Order;
use App\Models\Wishlist;
use App\Models\Review;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthProfileController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('profil');
        }
        return view('login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|string|max:255',
            'password' => 'required|string|max:255',
        ], [
            'email.required' => 'Введите email или имя пользователя.',
        ]);

        // Allow login by email or phone/name
        $fieldType = filter_var($request->email, FILTER_VALIDATE_EMAIL) ? 'email' : 'name';

        if (Auth::attempt([$fieldType => $request->email, 'password' => $request->password])) {
            $request->session()->regenerate();
            return redirect()->intended(route('profil'))->with('success', 'С возвращением!');
        }

        return back()->withErrors([
            'email' => 'Неверный логин или пароль.',
        ])->onlyInput('email');
    }

    public function showRegister()
    {
        if (Auth::check()) {
            return redirect()->route('profil');
        }
        return view('register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:255', 'regex:/^[\p{L}\s-]+$/u'],
            'first_name' => ['nullable', 'string', 'min:2', 'max:255', 'regex:/^[\p{L}\s-]+$/u'],
            'email' => ['required', 'email:rfc', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:20', 'regex:/^\+?[0-9\s()\-]{10,20}$/'],
            'password' => ['required', 'string', 'max:255', Password::min(8)->mixedCase()->numbers()->symbols(), 'confirmed'],
        ], [
            'name.regex' => 'Имя может содержать только буквы, пробелы и дефисы.',
            'first_name.regex' => 'Фамилия может содержать только буквы, пробелы и дефисы.',
            'email.email' => 'Введите корректный email, например name@example.com.',
            'email.unique' => 'Пользователь с таким email уже зарегистрирован.',
            'phone.regex' => 'Введите корректный номер телефона.',
            'password.confirmed' => 'Пароли не совпадают.',
            'password.min' => 'Пароль должен содержать минимум 8 символов.',
            'password.mixed' => 'Пароль должен содержать заглавные и строчные буквы.',
            'password.numbers' => 'Пароль должен содержать хотя бы одну цифру.',
            'password.symbols' => 'Пароль должен содержать хотя бы один спецсимвол.',
        ]);

        $user = User::create([
            'name' => $request->name,
            'last_name' => $request->first_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => $request->password,
            'bonus_balance' => 500, // 500 welcome bonuses
            'is_admin' => false,
        ]);

        Auth::login($user);

        return redirect()->route('profil')->with('success', 'Регистрация успешна! Вам начислено 500 приветственных бонусов.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Вы вышли из системы.');
    }

    public function profile()
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('info', 'Пожалуйста, войдите в аккаунт.');
        }

        $user = Auth::user();
        $orders = Order::with('items.product')->where('user_id', $user->id)->orderByDesc('id')->get();
        $wishlists = Wishlist::with('product')->where('user_id', $user->id)->get();

        return view('profil', compact('user', 'orders', 'wishlists'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:255', 'regex:/^[\p{L}\s-]+$/u'],
            'last_name' => ['nullable', 'string', 'min:2', 'max:255', 'regex:/^[\p{L}\s-]+$/u'],
            'email' => ['required', 'email:rfc', 'max:255', 'unique:users,email,' . $user->id],
            'phone' => ['nullable', 'string', 'max:20', 'regex:/^\+?[0-9\s()\-]{10,20}$/'],
        ], [
            'email.email' => 'Введите корректный email, например name@example.com.',
            'email.unique' => 'Пользователь с таким email уже зарегистрирован.',
            'phone.regex' => 'Введите корректный номер телефона.',
        ]);

        $user->name = $request->name;
        $user->last_name = $request->last_name;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->save();

        return redirect()->route('profil')->with('profile_success', 'Личные данные успешно обновлены.');
    }

    public function changePassword(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'old_password' => 'required|string|max:255',
            'new_password' => ['required', 'string', 'max:255', Password::min(8)->mixedCase()->numbers()->symbols()],
            'new_rel_password' => 'required|string|max:255|same:new_password',
        ], [
            'new_password.min' => 'Новый пароль должен содержать минимум 8 символов.',
            'new_password.mixed' => 'Новый пароль должен содержать заглавные и строчные буквы.',
            'new_password.numbers' => 'Новый пароль должен содержать хотя бы одну цифру.',
            'new_password.symbols' => 'Новый пароль должен содержать хотя бы один спецсимвол.',
            'new_rel_password.same' => 'Пароли не совпадают.',
        ]);

        if (!Hash::check($request->old_password, $user->password)) {
            return redirect()->route('profil')->with('password_error', 'Текущий пароль указан неверно.');
        }

        $user->password = $request->new_password;
        $user->save();

        return redirect()->route('profil')->with('password_success', 'Пароль успешно изменён.');
    }

    public function activateBonusCode(Request $request)
    {
        $request->validate(['bonus_code' => 'required|string|max:50|regex:/^[A-Za-z0-9_-]+$/']);

        $user = Auth::user();
        $code = strtoupper(trim($request->bonus_code));

        if ($code === 'BONUS500' || $code === 'FRIEND') {
            if ($user->bonus_code_used) {
                return redirect()->route('profil')->with('bonus_error', 'Вы уже использовали бонусный код.');
            }

            $user->bonus_balance += 500;
            $user->bonus_code_used = true;
            $user->save();
            return redirect()->route('profil')->with('bonus_success', 'Код успешно активирован! Начислено 500 бонусов.');
        }

        return redirect()->route('profil')->with('bonus_error', 'Неверный бонусный код.');
    }

    public function toggleWishlist(Request $request, $productId)
    {
        if (!Auth::check()) {
            return response()->json(['status' => 'auth_required', 'redirect' => route('login')], 401);
        }

        $userId = Auth::id();
        $existing = Wishlist::where('user_id', $userId)->where('product_id', $productId)->first();

        if ($existing) {
            $existing->delete();
            $added = false;
        } else {
            Wishlist::create(['user_id' => $userId, 'product_id' => $productId]);
            $added = true;
        }

        if ($request->wantsJson()) {
            return response()->json(['status' => 'success', 'added' => $added]);
        }

        return back()->with('success', $added ? 'Товар добавлен в избранное' : 'Товар удален из избранного');
    }

    public function storeReview(Request $request, $productId)
    {
        $request->validate([
            'author_name' => 'required|string|max:255',
            'rating' => 'required|integer|min:1|max:5',
            'text' => 'required|string|min:3|max:2000',
        ]);

        Review::create([
            'product_id' => $productId,
            'user_id' => Auth::id(),
            'author_name' => $request->author_name,
            'rating' => $request->rating,
            'text' => $request->text,
        ]);

        return back()->with('review_success', 'Спасибо за отзыв! Он опубликован.');
    }
}
