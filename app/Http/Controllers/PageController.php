<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    protected array $menuItems = [
        'shop'     => 'Главная',
        'story'    => 'Наша история',
        'locator'  => 'Поиск магазинов',
        'contact'  => 'Контакты',
        'products' => 'Товары',
    ];

    protected array $titles = [
        'shop'     => 'MELLOW COFFEE Co.',
        'story'    => 'Наши истоки',
        'locator'  => 'Найти нас',
        'contact'  => 'На связи',
        'login'    => 'Вход',
        'register' => 'Регистрация',
        'products' => 'Наш кофе',
        'cart'     => 'Корзина',
    ];

    protected array $darkPages = ['story', 'contact', 'login', 'register'];

    protected function buildViewData(string $page): array
    {
        $keys = array_keys($this->menuItems);
        $currentIndex = array_search($page, $keys);
        if ($currentIndex === false) {
            $currentIndex = 0;
        }

        $nextIndex = ($currentIndex + 1) % count($keys);
        $prevIndex = ($currentIndex - 1 < 0) ? count($keys) - 1 : $currentIndex - 1;

        return [
            'page'         => $page,
            'menuItems'    => $this->menuItems,
            'pageTitle'    => $this->titles[$page] ?? 'MELLOW COFFEE Co.',
            'isDarkMode'   => in_array($page, $this->darkPages),
            'currentIndex' => $currentIndex,
            'nextPage'     => $keys[$nextIndex],
            'prevPage'     => $keys[$prevIndex],
        ];
    }

    public function index()
    {
        return redirect()->route('shop');
    }

    public function shop()
    {
        return view('pages.shop', $this->buildViewData('shop'));
    }

    public function story()
    {
        return view('pages.story', $this->buildViewData('story'));
    }

    public function locator()
    {
        return view('pages.locator', $this->buildViewData('locator'));
    }

    public function contact()
    {
        return view('pages.contact', $this->buildViewData('contact'));
    }

    public function login()
    {
        return view('pages.login', $this->buildViewData('login'));
    }

    public function register()
    {
        return view('pages.register', $this->buildViewData('register'));
    }

    public function products()
    {
        return view('pages.products', $this->buildViewData('products'));
    }

    public function seasonal()
    {
        return view('pages.seasonal', $this->buildViewData('products'));
    }

    public function signature()
    {
        return view('pages.signature', $this->buildViewData('products'));
    }

    public function classic()
    {
        return view('pages.classic', $this->buildViewData('products'));
    }
}
