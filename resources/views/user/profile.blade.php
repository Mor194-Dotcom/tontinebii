@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Mon Profil</h1>
        <p>Nom : {{ $user->name }}</p>
        <p>Email : {{ $user->email }}</p>
        <p>Rôle : {{ $user->profil }}</p>
    </div>
@endsection
