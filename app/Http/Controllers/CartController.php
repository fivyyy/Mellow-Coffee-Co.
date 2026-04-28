<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\CartItem;

class CartController extends Controller
{
    // Получить session_id текущего пользователя
    private function getSessionId()
    {
        return session()->getId();
    }

    // Страница корзины
        public function index()
    {
        $sessionId = $this->getSessionId();
        $cartItems = CartItem::where('session_id', $sessionId)
            ->with('product')
            ->get();
        
        $total = $cartItems->sum(function ($item) {
            return $item->product->price * $item->quantity;
        });

        return view('pages.cart', [
            'cartItems' => $cartItems,
            'total' => $total,
            'page' => 'cart',
            'pageTitle' => 'Корзина',
            'isDarkMode' => false,
            'menuItems' => [
                'shop' => 'Главная',
                'products' => 'Товары',
                'story' => 'Наша история',
                'locator' => 'Поиск магазинов',
                'contact' => 'Контакты',
            ],
            'currentIndex' => 0,
            'nextPage' => 'shop',
            'prevPage' => 'shop',
        ]);
    }
    
    // Добавить товар в корзину
    public function add(Request $request)
    {
        $sessionId = $this->getSessionId();
        $productId = $request->input('product_id');

        // Если товар уже в корзине — увеличим количество
        $cartItem = CartItem::where('session_id', $sessionId)
            ->where('product_id', $productId)
            ->first();

        if ($cartItem) {
            $cartItem->increment('quantity');
        } else {
            CartItem::create([
                'session_id' => $sessionId,
                'product_id' => $productId,
                'quantity'   => 1,
            ]);
        }

        return redirect()->route('cart')->with('success', 'Товар добавлен в корзину!');
    }

    // Увеличить количество
    public function increase($id)
    {
        $item = CartItem::where('id', $id)
            ->where('session_id', $this->getSessionId())
            ->firstOrFail();
        $item->increment('quantity');

        return redirect()->route('cart');
    }

    // Уменьшить количество
    public function decrease($id)
    {
        $item = CartItem::where('id', $id)
            ->where('session_id', $this->getSessionId())
            ->firstOrFail();

        if ($item->quantity > 1) {
            $item->decrement('quantity');
        } else {
            $item->delete();
        }

        return redirect()->route('cart');
    }

    // Удалить товар из корзины
    public function remove($id)
    {
        CartItem::where('id', $id)
            ->where('session_id', $this->getSessionId())
            ->delete();

        return redirect()->route('cart');
    }

    // Очистить всю корзину
    public function clear()
    {
        CartItem::where('session_id', $this->getSessionId())->delete();
        return redirect()->route('cart');
    }
}
