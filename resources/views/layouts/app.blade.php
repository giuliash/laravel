<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MovieHub</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>

<nav class="navbar">
    <div class="logo">🎬 MovieHub</div>

    <div class="nav-links">
        @guest
            <a href="/login">Login</a>
            <a href="/register" class="register-btn">Registrati</a>
            
        @endguest

        @auth
            <a href="/account" class="username">
    👋          {{ auth()->user()->name }}
            </a>

            <a href="/account">Il Mio Account</a>

            <form action="/logout" method="POST">
                @csrf
            <button type="submit">Logout</button>
            </form>
        @endauth
    </div>
</nav>

<div class="container">
    @yield('content')
</div>

</body>
</html>