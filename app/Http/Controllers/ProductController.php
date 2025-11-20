<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Tag;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();
        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'quantity' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'expiration_date' => 'nullable|date',
            'status' => 'required|string|in:active,inactive',
        ]);

        $product = Product::create($data);

        return redirect()->route('products.index')
            ->with('success', 'Produkts veiksmīgi izveidots!');
    }

    public function show(Product $product)
    {
        return view('products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'quantity' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'expiration_date' => 'nullable|date',
            'status' => 'required|string|in:active,inactive',
        ]);

        $product->fill($data);
        
        $product->save();

        return redirect()->route('products.show', $product)
            ->with('success', 'Produkts veiksmīgi atjaunināts!');
    }

    // 🔹 AJAX endpoints
    public function increaseQuantity(Request $request, Product $product)
    {
        $data = $request->validate(['amount' => 'required|integer|min:1']);
        $product->increaseQuantity($data['amount']);

        return response()->json([
            'success' => true,
            'quantity' => $product->quantity,
        ]);
    }

    public function decreaseQuantity(Request $request, Product $product)
    {
        $data = $request->validate(['amount' => 'required|integer|min:1']);

        try {
            $product->decreaseQuantity($data['amount']);
        } catch (\InvalidArgumentException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'quantity' => $product->quantity,
            ], 400);
        }

        return response()->json([
            'success' => true,
            'quantity' => $product->quantity,
        ]);
    }

    
    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('products.index');
    }


    public function attachTags(Request $request, Product $product)
{
    $data = $request->validate([
        'tags' => 'array',
        'tags.*' => 'string|max:50',
    ]);

    $tagIds = [];
    foreach ($data['tags'] as $tagName) {
        $tag = Tag::firstOrCreate(['name' => $tagName]);
        $tagIds[] = $tag->id;
    }

    $product->tags()->syncWithoutDetaching($tagIds);

    return redirect()->route('products.show', $product)
        ->with('success', 'Birkas pievienotas produktam!');
}

}
