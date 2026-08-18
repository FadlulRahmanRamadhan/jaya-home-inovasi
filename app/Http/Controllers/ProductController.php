<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category');

        // Filter kategori
        $activeCategory = null;

        if ($request->filled('category')) {
            $activeCategory = Category::where(
                'slug',
                $request->category
            )->first();

            if ($activeCategory) {
                $query->where(
                    'category_id',
                    $activeCategory->id
                );
            }
        }

        // Search produk
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Sorting
        switch ($request->sort) {
            case 'price_low':
                $query->orderBy('price', 'asc');
                break;

            case 'price_high':
                $query->orderBy('price', 'desc');
                break;

            case 'name':
                $query->orderBy('name', 'asc');
                break;

            default:
                $query->latest();
                break;
        }

        // Pagination
        $products = $query->paginate(12);

        // Semua kategori
        $categories = Category::all();

        // Produk unggulan
        $featuredProducts = Product::with('category')
            ->where('is_featured', true)
            ->take(6)
            ->get();

        return view(
            'products.index',
            compact(
                'products',
                'categories',
                'featuredProducts',
                'activeCategory'
            )
        );
    }

    // Produk berdasarkan kategori
    public function category(Category $category)
    {
        $products = Product::with('category')
            ->where('category_id', $category->id)
            ->where('is_active', true)
            ->latest()
            ->paginate(12);

        $categories = Category::all();

        $featuredProducts = Product::with('category')
            ->where('is_featured', true)
            ->where('is_active', true)
            ->take(6)
            ->get();

        $activeCategory = $category;

        return view(
            'products.index',
            compact(
                'products',
                'categories',
                'featuredProducts',
                'activeCategory'
            )
        );
    }

   public function show(Product $product)
{
    $product->load('category');

    // Produk terkait dari kategori yang sama
    $relatedProducts = Product::with('category')
        ->where('category_id', $product->category_id)
        ->where('id', '!=', $product->id)
        ->where('is_active', true)
        ->latest()
        ->take(4)
        ->get();

    return view(
        'products.show',
        compact('product', 'relatedProducts')
    );
}
}