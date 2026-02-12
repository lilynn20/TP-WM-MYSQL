@extends('layout')
@section('title', $article->title)
@section('content')
<h2>{{ $article->title }}</h2>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<p><strong>Auteur:</strong> {{ $article->user->name }}</p>
<p><strong>Créé le:</strong> {{ $article->created_at->format('d/m/Y H:i') }}</p>

@if($article->image_path)
    <img src="{{ asset('storage/' . $article->image_path) }}" alt="{{ $article->title }}" style="max-width: 500px; height: auto;">
@endif

<div>
    {!! nl2br(e($article->content)) !!}
</div>

<a href="{{ route('articles.edit', $article) }}" class="btn btn-warning">Modifier</a>
<form action="{{ route('articles.destroy', $article) }}" method="POST" style="display:inline;">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr ?')">Supprimer</button>
</form>
<a href="{{ route('articles.index') }}" class="btn btn-secondary">Retour</a>
@endsection
