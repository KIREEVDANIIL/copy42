<?php
// app/Http/Controllers/CatalogController.php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query();

        // Фильтр по категории
        if ($request->has('category') && $request->category != '') {
            $query->where('category', $request->category);
        }

        // Фильтр по бренду
        if ($request->has('brand') && $request->brand != '') {
            $query->where('brand', $request->brand);
        }

        // Фильтр по наличию
        if ($request->has('availability') && $request->availability != '') {
            if ($request->availability == 'in_stock') {
                $query->where('stock', '>', 0);
            } elseif ($request->availability == 'out_of_stock') {
                $query->where('stock', '<=', 0);
            }
        }

        // Сортировка
        if ($request->has('sort') && $request->sort != '') {
            switch ($request->sort) {
                case 'price_asc':
                    $query->orderBy('price', 'asc');
                    break;
                case 'price_desc':
                    $query->orderBy('price', 'desc');
                    break;
                case 'name_asc':
                    $query->orderBy('name', 'asc');
                    break;
                case 'name_desc':
                    $query->orderBy('name', 'desc');
                    break;
                case 'newest':
                    $query->orderBy('created_at', 'desc');
                    break;
                case 'stock_desc':
                    $query->orderBy('stock', 'desc');
                    break;
                default:
                    $query->orderBy('created_at', 'desc');
                    break;
            }
        } else {
            // Сортировка по умолчанию
            $query->orderBy('created_at', 'desc');
        }

        $products = $query->paginate(12)->withQueryString();

        return view('catalog', compact('products'));
    }

    public function show(Product $product)
    {
        return view('product.show', compact('product'));
    }
}