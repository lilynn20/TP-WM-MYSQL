@extends('layout')
@section('title', 'Modifier article')
@section('content')
<h2>Modifier l'article</h2>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('articles.update', $article) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    
    <div class="form-group">
        <label for="title">Titre</label>
        <input type="text" id="title" name="title" value="{{ old('title', $article->title) }}" class="form-control @error('title') is-invalid @enderror">
        @error('title')
            <span class="invalid-feedback">{{ $message }}</span>
        @enderror
    </div>
    
    <div class="form-group">
        <label for="content">Contenu</label>
        <textarea id="content" name="content" class="form-control @error('content') is-invalid @enderror">{{ old('content', $article->content) }}</textarea>
        @error('content')
            <span class="invalid-feedback">{{ $message }}</span>
        @enderror
    </div>
    
    <div class="form-group">
        <label for="image">Image</label>
        @if($article->image_path)
            <div>
                <img src="{{ asset('storage/' . $article->image_path) }}" alt="{{ $article->title }}" style="max-width: 100px; height: auto;">
            </div>
        @endif
        <input type="file" id="image" name="image" class="form-control @error('image') is-invalid @enderror">
        @error('image')
            <span class="invalid-feedback">{{ $message }}</span>
        @enderror
    </div>
    
    <button type="submit" class="btn btn-primary">Modifier</button>
    <a href="{{ route('articles.index') }}" class="btn btn-secondary">Annuler</a>
</form>
@endsection
