@extends('layout')
@section('title', 'Articles')
@section('content')
<h2>Articles</h2>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<form action="{{ route('articles.index') }}" method="GET" style="margin-bottom: 20px;">
    <input type="text" name="search" placeholder="Rechercher par titre" value="{{ request('search') }}">
    <button type="submit">Rechercher</button>
    @if(request('search'))
        <a href="{{ route('articles.index') }}">Réinitialiser</a>
    @endif
</form>

<a href="{{ route('articles.create') }}" class="btn btn-primary">Créer un article</a>

<table class="table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Titre</th>
            <th>Auteur</th>
            <th>Date de création</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($articles as $article)
        <tr>
            <td>{{ $article->id }}</td>
            <td>{{ $article->title }}</td>
            <td>{{ $article->user->name }}</td>
            <td>{{ $article->created_at->format('d/m/Y H:i') }}</td>
            <td>
                <a href="{{ route('articles.show', $article) }}" class="btn btn-sm btn-info">Voir</a>
                <a href="{{ route('articles.edit', $article) }}" class="btn btn-sm btn-warning">Modifier</a>
                <form action="{{ route('articles.destroy', $article) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Êtes-vous sûr ?')">Supprimer</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

{{ $articles->links() }}
@endsection
