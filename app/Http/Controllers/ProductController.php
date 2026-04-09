<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Http\Requests\ProductRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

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

    public function store(ProductRequest $request)
    {
        $data = $request->validated();
        // Gestion de l'upload de l'image
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products/images', 'public');
        }
        // Gestion de l'upload du PDF
        if ($request->hasFile('pdf')) {
            $data['pdf'] = $request->file('pdf')->store('products/pdfs', 'public');
        }
        Product::create($data);
        return redirect()->route('products.index')->with('success', 'Produit ajouté avec succès.');
    }

    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    public function update(ProductRequest $request, Product $product)
    {
        $data = $request->validated();
        // Gestion de l'upload de l'image
        if ($request->hasFile('image')) {
            // Supprimer l'ancienne image si besoin
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $request->file('image')->store('products/images', 'public');
        }
        // Gestion de l'upload du PDF
        if ($request->hasFile('pdf')) {
            if ($product->pdf) {
                Storage::disk('public')->delete($product->pdf);
            }
            $data['pdf'] = $request->file('pdf')->store('products/pdfs', 'public');
        }
        $product->update($data);
        return redirect()->route('products.index')->with('success', 'Produit modifié avec succès.');
    }

    public function destroy(Product $product)
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        if ($product->pdf) {
            Storage::disk('public')->delete($product->pdf);
        }
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Produit supprimé avec succès.');
    }
}
