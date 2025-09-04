<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller
{
    // Mostrar todos los productos de la tienda del usuario
    public function index()
    {
        $products = Auth::user()->store?->products ?? collect();
        return view('products.index', compact('products'));
    }

    // Formulario para crear producto
    public function create()
    {
        $categories = Category::all(); // Para el select de categorías
        return view('products.create', compact('categories'));
    }

    // Guardar nuevo producto
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
            'category_id' => 'required|exists:categories,id',
            'stock' => 'required|integer|min:1|max:50', // Limite de 50
        ]);

        $imagePath = $request->file('image')?->store('products','public');

        Auth::user()->store->products()->create([
            'name' => $validated['name'],
            'price' => $validated['price'],
            'description' => $validated['description'] ?? null,
            'image' => $imagePath,
            'category_id' => $validated['category_id'],
            'user_id' => Auth::id(),
            'stock' => $validated['stock'], // Guardar stock
        ]);

        return redirect()->route('products.index')->with('status','Producto creado.');
    }

    // Formulario para editar producto
    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('products.edit', compact('product', 'categories'));
    }

    // Actualizar producto
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
            'category_id' => 'required|exists:categories,id',
        ]);

        if($request->hasFile('image')){
            $validated['image'] = $request->file('image')->store('products','public');
        }

        $product->update($validated);

        return redirect()->route('products.index')->with('status','Producto actualizado.');
    }

    // Eliminar producto
    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('products.index')->with('status','Producto eliminado.');
    }
}
