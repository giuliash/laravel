@extends('layouts.app')

@section('content')

<div class="auth-container">

    <form class="auth-card" method="POST" action="/register">
        @csrf

        <h2>Registrazione</h2>

        <input type="text" name="name" placeholder="Nome">
        <input type="email" name="email" placeholder="Email">
        <input type="password" name="password" placeholder="Password">

        <button type="submit">Registrati</button>
    </form>

</div>

@endsection