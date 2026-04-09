@extends('layout')
@section('title','Inscription')
@section('content')
<h2>Inscription</h2>
@if(session('success'))
    <div style="color: green; margin-bottom: 10px;">{{ session('success') }}</div>
@endif
<form action="{{ route('register') }}" method="POST" style="max-width:400px;">
    @csrf
    <div style="margin-bottom:10px;">
        <label for="name">Nom :</label><br>
        <input type="text" id="name" name="name" value="{{ old('name') }}" required style="width:100%;">
        @error('name')
            <div style="color:red;">{{ $message }}</div>
        @enderror
    </div>
    <div style="margin-bottom:10px;">
        <label for="email">Email :</label><br>
        <input type="email" id="email" name="email" value="{{ old('email') }}" required style="width:100%;">
        @error('email')
            <div style="color:red;">{{ $message }}</div>
        @enderror
    </div>
    <div style="margin-bottom:10px;">
        <label for="password">Mot de passe :</label><br>
        <input type="password" id="password" name="password" required style="width:100%;">
        @error('password')
            <div style="color:red;">{{ $message }}</div>
        @enderror
    </div>
    <div style="margin-bottom:10px;">
        <label for="password_confirmation">Confirmation du mot de passe :</label><br>
        <input type="password" id="password_confirmation" name="password_confirmation" required style="width:100%;">
        @error('password_confirmation')
            <div style="color:red;">{{ $message }}</div>
        @enderror
    </div>
    <div style="margin-bottom:10px;">
        <label for="age">Âge :</label><br>
        <input type="number" id="age" name="age" value="{{ old('age') }}" required style="width:100%;">
        @error('age')
            <div style="color:red;">{{ $message }}</div>
        @enderror
    </div>
    <div style="margin-bottom:10px;">
        <label for="phone">Téléphone :</label><br>
        <input type="text" id="phone" name="phone" value="{{ old('phone') }}" required style="width:100%;">
        @error('phone')
            <div style="color:red;">{{ $message }}</div>
        @enderror
    </div>
    <button type="submit">S'inscrire</button>
</form>
@endsection
