@extends('layout')
@section('title', '403 - Accès interdit')
@section('content')
<h2>403 - Accès interdit</h2>
<p>Vous n'avez pas la permission d'accéder à cette ressource.</p>
<a href="{{ route('home') }}">Retour à l'accueil</a>
@endsection
6t