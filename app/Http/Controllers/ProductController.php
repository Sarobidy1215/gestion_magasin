<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class ProductController extends Controller
{
    /**
     * Affiche la liste des produits pour le Magasinier (Gestion).
     */
    public function index()
    {
        return Inertia::render('Products/Index', [
            'products' => Product::latest()->get(),
        ]);
    }

    /**
     * Affiche la vitrine publique pour les clients.
     */
    public function publicIndex()
    {
        return Inertia::render('Welcome', [
            'products' => Product::all(),
        ]);
    }

    public function create()
    {
        return redirect()->route('products.index');
    }

    /**
     * Enregistre un nouveau produit avec gestion d'image.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048', // Validation image
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            // Stockage dans storage/app/public/products
            $imagePath = $request->file('image')->store('products', 'public');
        }

        Product::create([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'price' => $validated['price'],
            'quantity' => $validated['quantity'],
            'image' => $imagePath, // On enregistre le chemin
            'user_id' => auth()->id(),
        ]);

        return redirect()->back()->with('success', 'Produit ajouté avec succès !');
    }

    /**
     * Met à jour un produit (Gestion du remplacement d'image).
     */
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            // Supprimer l'ancienne image si elle existe
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            // Stocker la nouvelle
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($validated);

        return redirect()->back()->with('success', 'Produit mis à jour !');
    }

    /**
     * Supprime un produit et son image associée.
     */
    public function destroy(Product $product)
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        
        $product->delete();

        return redirect()->back()->with('success', 'Produit supprimé.');
    }
}