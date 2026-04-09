@extends('layout')
@section('title', 'Ajouter un produit')
@section('content')
<h2>Ajouter un produit</h2>
@if($errors->any())
    <div style="color:red;">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
<form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" style="max-width:500px;">
    @csrf
    <div style="margin-bottom:10px;">
        <label>Nom :</label><br>
        <input type="text" name="name" value="{{ old('name') }}" required>
        @error('name')<div style="color:red;">{{ $message }}</div>@enderror
    </div>
    <div style="margin-bottom:10px;">
        <label>Code produit :</label><br>
        <input type="text" name="code" value="{{ old('code') }}" required>
        @error('code')<div style="color:red;">{{ $message }}</div>@enderror
    </div>
    <div style="margin-bottom:10px;">
        <label>Prix :</label><br>
        <input type="number" name="price" value="{{ old('price') }}" step="0.01" required>
        @error('price')<div style="color:red;">{{ $message }}</div>@enderror
    </div>
    <div style="margin-bottom:10px;">
        <label>Quantité :</label><br>
        <input type="number" name="quantity" value="{{ old('quantity') }}" required>
        @error('quantity')<div style="color:red;">{{ $message }}</div>@enderror
    </div>
    <div style="margin-bottom:10px;">
        <label>Catégorie :</label><br>
        <input type="text" name="category" value="{{ old('category') }}" required>
        @error('category')<div style="color:red;">{{ $message }}</div>@enderror
    </div>
    <div style="margin-bottom:10px;">
        <label>Statut :</label><br>
        <select name="status" required>
            <option value="actif" {{ old('status') == 'actif' ? 'selected' : '' }}>Actif</option>
            <option value="inactif" {{ old('status') == 'inactif' ? 'selected' : '' }}>Inactif</option>
        </select>
        @error('status')<div style="color:red;">{{ $message }}</div>@enderror
    </div>
    <div style="margin-bottom:10px;">
        <label>Image :</label><br>
        <input type="file" name="image" accept="image/png,image/jpeg" required>
        @error('image')<div style="color:red;">{{ $message }}</div>@enderror
    </div>
    <div style="margin-bottom:10px;">
        <label>Fichier PDF (optionnel) :</label><br>
        <input type="file" name="pdf" accept="application/pdf">
        @error('pdf')<div style="color:red;">{{ $message }}</div>@enderror
    </div>
    <button type="submit">Ajouter</button>
    <a href="{{ route('products.index') }}">Annuler</a>
</form>
@endsection
