<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\User;
use App\Models\CartItem;

class AdminController extends Controller
{
    // Главная админки
    public function dashboard()
    {
        $stats = [
            'users' => User::count(),
            'products' => Product::count(),
            'orders' => CartItem::distinct('session_id')->count('session_id'),
        ];

        return view('admin.dashboard', compact('stats'));
    }

    // Список товаров
    public function products()
    {
        $products = Product::all();
        return view('admin.products', compact('products'));
    }

    // Форма создания товара
    public function createProduct()
    {
        return view('admin.product-create');
    }

    // Сохранение нового товара
    public function storeProduct(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|string',
        ]);

        Product::create($validated);

        return redirect()->route('admin.products')->with('success', 'Товар добавлен!');
    }

    // Форма редактирования товара
    public function editProduct($id)
    {
        $product = Product::findOrFail($id);
        return view('admin.product-edit', compact('product'));
    }

    // Обновление товара
    public function updateProduct(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|string',
        ]);

        $product = Product::findOrFail($id);
        $product->update($validated);

        return redirect()->route('admin.products')->with('success', 'Товар обновлён!');
    }

    // Удаление товара
    public function deleteProduct($id)
    {
        Product::findOrFail($id)->delete();
        return redirect()->route('admin.products')->with('success', 'Товар удалён!');
    }

    // Список пользователей
    public function users()
    {
        $users = User::all();
        return view('admin.users', compact('users'));
    }
}
