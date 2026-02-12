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
@endsection
