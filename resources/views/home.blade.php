@extends('layout')
@section('title','Home')
@section('content')
<h2>Accueil (Public)</h2>
<p>Comptes de test :</p>
<ul>
    <li>admin@test.com / admin12345</li>
    <li>user@test.com / user12345</li>
</ul>
@if($article && $article->user)
    <p>Auteur de l'article : {{ $article->user->name }}</p>
@endif
<hr>
<h3>Contactez-nous</h3>
@if(session('success'))
    <div style="color: green; margin-bottom: 10px;">{{ session('success') }}</div>
@endif

@if($errors->any())
    <div style="color: red; margin-bottom: 10px;">
        <ul style="margin:0; padding-left:20px;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
<form action="{{ route('contact.send') }}" method="POST" style="max-width:400px;">
    @csrf
    <div style="margin-bottom:10px;">
        <label for="name">Nom :</label><br>
        <input type="text" id="name" name="name" required style="width:100%;">
    </div>
    <div style="margin-bottom:10px;">
        <label for="email">Email :</label><br>
        <input type="email" id="email" name="email" required style="width:100%;">
    </div>
    <div style="margin-bottom:10px;">
        <label for="message">Message :</label><br>
        <textarea id="message" name="message" rows="4" required style="width:100%;"></textarea>
    </div>
    <button type="submit">Envoyer</button>
</form>
@endsection
