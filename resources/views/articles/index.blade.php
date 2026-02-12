@extends('layout')
@section('title', 'Articles')
@section('content')
<h2>Articles</h2>

<a href="{{ route('articles.create') }}" class="btn btn-primary">Créer un article</a>

<table class="table">
    <thead>
        <tr>
            <th>Title</th>
            <th>Auteur</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($articles as $article)
        <tr>
            <td>{{ $article->title }}</td>
            <td>{{ $article->user->name }}</td>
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
@endsection
