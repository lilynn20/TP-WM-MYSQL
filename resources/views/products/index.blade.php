@extends('layout')
@section('title', 'Produits')
@section('content')
<h2>Liste des produits</h2>
@if(session('success'))
    <div style="color: green;">{{ session('success') }}</div>
@endif
<a href="{{ route('products.create') }}">Ajouter un produit</a>
<table border="1" cellpadding="8" style="margin-top:20px; width:100%;">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Code</th>
            <th>Prix</th>
            <th>Quantité</th>
            <th>Catégorie</th>
            <th>Statut</th>
            <th>Image</th>
            <th>PDF</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
    @foreach($products as $product)
        <tr>
            <td>{{ $product->id }}</td>
            <td>{{ $product->name }}</td>
            <td>{{ $product->code }}</td>
            <td>{{ $product->price }}</td>
            <td>{{ $product->quantity }}</td>
            <td>{{ $product->category }}</td>
            <td>{{ $product->status }}</td>
            <td>
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" alt="image" width="50">
                @endif
            </td>
            <td>
                @if($product->pdf)
                    <a href="{{ asset('storage/' . $product->pdf) }}" target="_blank">Voir PDF</a>
                @endif
            </td>
            <td>
                <a href="{{ route('products.edit', $product) }}">Modifier</a>
                <form action="{{ route('products.destroy', $product) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Supprimer ce produit ?')">Supprimer</button>
                </form>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
@endsection
