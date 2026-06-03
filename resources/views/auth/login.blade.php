@extends('layouts.app')

@section('content')

<div class="auth-container">

    <form class="auth-card" method="POST" action="/login">
        @csrf

        <h2>Login</h2>

        @if(session('error'))
            <div class="error-box">
                {{ session('error') }}
            </div>
        @endif

        <input type="email" name="email" placeholder="Email">
        <input type="password" name="password" placeholder="Password">

        <button type="submit">Accedi</button>
    </form>

</div>

@endsection