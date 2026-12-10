<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Room;
use App\Models\ProductCategory;
use App\Models\Tag;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function index()
    {
        $rooms = Room::all();

        return view('user.home.index', compact('rooms'));
    }

    public function search(Request $request)
    {
        $selectedCategoryId = $request->query('category');
        $selectedTagId = $request->query('tag');
        $categories = ProductCategory::orderBy('name')->get();
        $tags = Tag::orderBy('name')->get();
        $products = Product::query();
        if ($selectedCategoryId) {
            $products->where('product_category_id', $selectedCategoryId);
        }
        if ($selectedTagId) {
            $products->whereHas('tags', function ($query) use ($selectedTagId) {
                $query->where('tag_id', $selectedTagId);
            });
        }
        $products = $products->with('category')->get();

        return view('user.home.search', compact('products', 'categories', 'tags', 'selectedCategoryId', 'selectedTagId'));
    }
}
