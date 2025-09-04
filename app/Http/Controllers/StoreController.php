<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Models\Store;

class StoreController extends Controller
{
    public function create()
    {
        if (Auth::user()->store) {
            return redirect()->route('store.index');
        }
        return view('store.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'direccion'   => 'required|string|max:255',
            'logo'        => 'nullable|image|max:2048',
            'cover_image' => 'nullable|image|max:4096',
        ]);

        $slug = Str::slug($validated['name']);
        $i = 1;
        while (Store::where('slug', $slug)->exists()) {
            $slug = Str::slug($validated['name']) . '-' . $i++;
        }

        $logoPath  = $request->file('logo')?->store('logos', 'public');
        $coverPath = $request->file('cover_image')?->store('covers', 'public');

        Store::create([
            'user_id'     => Auth::id(),
            'name'        => $validated['name'],
            'description' => $validated['description'] ?? null,
            'direccion'   => $validated['direccion'],
            'logo'        => $logoPath,
            'cover_image' => $coverPath,
            'slug'        => $slug,
        ]);

        return redirect()
            ->route('products.index')
            ->with('status', 'Tienda creada, ahora puedes añadir productos.');
    }

    public function edit(Store $store)
    {
        if ($store->user_id !== Auth::id()) {
            abort(403);
        }

        return view('store.edit', compact('store'));
    }

    public function update(Request $request, Store $store)
    {
        if ($store->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'direccion'   => 'required|string|max:255',
            'logo'        => 'nullable|image|max:2048',
            'cover_image' => 'nullable|image|max:4096',
        ]);

        // Actualizar slug si cambia el nombre
        if ($store->name !== $validated['name']) {
            $slug = Str::slug($validated['name']);
            $i = 1;
            while (Store::where('slug', $slug)->where('id', '!=', $store->id)->exists()) {
                $slug = Str::slug($validated['name']) . '-' . $i++;
            }
            $store->slug = $slug;
        }

        $store->name = $validated['name'];
        $store->description = $validated['description'] ?? null;
        $store->direccion = $validated['direccion'];

        // Guardar archivos nuevos si existen
        if ($request->hasFile('logo')) {
            $store->logo = $request->file('logo')->store('logos', 'public');
        }
        if ($request->hasFile('cover_image')) {
            $store->cover_image = $request->file('cover_image')->store('covers', 'public');
        }

        $store->save();

        return redirect()->route('store.index')
            ->with('status', 'Tienda actualizada correctamente.');
    }
}
