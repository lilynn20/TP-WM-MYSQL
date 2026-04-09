@extends('layout')
@section('title','Contact')
@section('content')
<h2>Contactez-nous</h2>
@if(session('success'))
    <div style="color: green; margin-bottom: 10px;">{{ session('success') }}</div>
@endif
<form action="{{ route('contact.send') }}" method="POST" style="max-width:400px;">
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
        <label for="message">Message :</label><br>
        <textarea id="message" name="message" rows="4" required style="width:100%;">{{ old('message') }}</textarea>
        @error('message')
            <div style="color:red;">{{ $message }}</div>
        @enderror
    </div>
    <button type="submit">Envoyer</button>
</form>
@endsection
