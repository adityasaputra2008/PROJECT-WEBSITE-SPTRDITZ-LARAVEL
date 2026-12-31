<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Look;
use App\Models\Product;
use App\Models\SiteSetting;
use Illuminate\View\View;

class StorefrontController extends Controller
{
    public function home(): View
    {
        $products = Product::cachedHomeProducts(8);
        $flagshipProduct = Product::cachedFlagshipProduct();
        $backgroundTheme = SiteSetting::backgroundTheme();

        return view('home', compact('products', 'flagshipProduct', 'backgroundTheme'));
    }

    public function collection(): View
    {
        $products = Product::cachedActiveCatalog(limit: 100);
        $looks = Look::cachedActiveLooks(limit: 50);

        return view('collection', compact('products', 'looks'));
    }

    public function about(): View
    {
        return view('about');
    }

    public function contact(): View
    {
        return view('contact');
    }

    public function cart(): View
    {
        return view('cart');
    }
}
