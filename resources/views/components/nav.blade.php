<nav>
    <a>Geocache Checker</a>
    @guest
        <a href="{{ route('login') }}">Login</a>
        <a href="{{ route( 'register') }}">Register</a>
    @endguest

    @auth
        <span>Hello, {{ Auth::user()->name }}</span>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Logout</button>
        </form>
    @endauth
</nav>

