<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['sizes', 'category']);

        // Поиск и сортировка только для авторизованных
        if ($request->user()) {
            if ($q = $request->input('q')) {
                $query->where('name', 'like', "%{$q}%");
            }

            if ($categoryId = $request->input('category_id')) {
                $query->where('category_id', $categoryId);
            }

            $query->orderBy($request->input('sort', 'name'), $request->input('dir', 'asc'));
        }

        return view('catalog', [
            'products' => $query->paginate(12),
            'categories' => Category::all(),
        ]);
    }

    public function show(Product $product)
    {
        $product->load('sizes');

        return view('product', compact('product'));
    }
}