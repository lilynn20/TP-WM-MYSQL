@extends('layout')
@section('title', 'Modifier le produit')
@section('content')
<h2>Modifier le produit</h2>
@if($errors->any())
    <div style="color:red;">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
<form action="{{ route('products.update', $product) }}" method="POST" enctype="multipart/form-data" style="max-width:500px;">
    @csrf
    @method('PUT')
    <div style="margin-bottom:10px;">
        <label>Nom :</label><br>
        <input type="text" name="name" value="{{ old('name', $product->name) }}" required>
        @error('name')<div style="color:red;">{{ $message }}</div>@enderror
    </div>
    <div style="margin-bottom:10px;">
        <label>Code produit :</label><br>
        <input type="text" name="code" value="{{ old('code', $product->code) }}" required>
        @error('code')<div style="color:red;">{{ $message }}</div>@enderror
    </div>
    <div style="margin-bottom:10px;">
        <label>Prix :</label><br>
        <input type="number" name="price" value="{{ old('price', $product->price) }}" step="0.01" required>
        @error('price')<div style="color:red;">{{ $message }}</div>@enderror
    </div>
    <div style="margin-bottom:10px;">
        <label>Quantité :</label><br>
        <input type="number" name="quantity" value="{{ old('quantity', $product->quantity) }}" required>
        @error('quantity')<div style="color:red;">{{ $message }}</div>@enderror
    </div>
    <div style="margin-bottom:10px;">
        <label>Catégorie :</label><br>
        <input type="text" name="category" value="{{ old('category', $product->category) }}" required>
        @error('category')<div style="color:red;">{{ $message }}</div>@enderror
    </div>
    <div style="margin-bottom:10px;">
        <label>Statut :</label><br>
        <select name="status" required>
            <option value="actif" {{ old('status', $product->status) == 'actif' ? 'selected' : '' }}>Actif</option>
            <option value="inactif" {{ old('status', $product->status) == 'inactif' ? 'selected' : '' }}>Inactif</option>
        </select>
        @error('status')<div style="color:red;">{{ $message }}</div>@enderror
    </div>
    <div style="margin-bottom:10px;">
        <label>Image :</label><br>
        @if($product->image)
            <img src="{{ asset('storage/' . $product->image) }}" alt="image" width="50"><br>
        @endif
        <input type="file" name="image" accept="image/png,image/jpeg">
        @error('image')<div style="color:red;">{{ $message }}</div>@enderror
    </div>
    <div style="margin-bottom:10px;">
        <label>Fichier PDF (optionnel) :</label><br>
        @if($product->pdf)
            <a href="{{ asset('storage/' . $product->pdf) }}" target="_blank">Voir PDF actuel</a><br>
        @endif
        <input type="file" name="pdf" accept="application/pdf">
        @error('pdf')<div style="color:red;">{{ $message }}</div>@enderror
    </div>
    <button type="submit">Mettre à jour</button>
    <a href="{{ route('products.index') }}">Annuler</a>
</form>
@endsection
