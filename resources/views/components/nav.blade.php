<nav class="p-1">
    <div class="max-lg:collapse bg-base-200 rounded-2xl">
        <input id="navbar-1-toggle" class="peer hidden" type="checkbox" />
        <label for="navbar-1-toggle" class="fixed inset-0 hidden max-lg:peer-checked:block"></label>
        <div class="collapse-title navbar">
            <div class="navbar-start">
                <label for="navbar-1-toggle" class="btn btn-ghost btn-square lg:hidden">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="inline-block h-5 w-5 stroke-current"> <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path> </svg>
                </label>
                <a href="{{ route('home') }}" class="btn btn-ghost text-xl">Geocache Checker</a>
            </div>

                <div class="navbar-center hidden lg:flex">
                    <ul class="menu menu-horizontal menu-lg">

                        <li><a href="{{ route('home') }}">Home</a></li>
                        @auth
                            <li><a href="{{ route('geocaches.index') }}">Your Geocaches</a></li>
                            <li><a href="{{ route('geocaches.create') }}">Create Geocache</a></li>
                        @endauth
                    </ul>
                </div>


            <div class="navbar-end hidden lg:flex">
                <ul class="menu menu-horizontal menu-lg">
                    @guest
                        <li><a href="{{ route('login') }}">Login</a></li>
                        <li><a href="{{ route('register') }}">Register</a></li>
                    @endguest

                    @auth
                        <li class="text-lg">Hello, {{ Auth::user()->name }}!</li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit">Logout</button>
                            </form>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>

        <div class="collapse-content lg:hidden z-1">

            <ul class="menu menu-lg">
                <li><a href="{{ route('home') }}">Home</a></li>

                @guest
                    <li><a href="{{ route('login') }}">Login</a></li>
                    <li><a href="{{ route('register') }}">Register</a></li>
                @endguest

                @auth
                    <li><a href="{{ route('geocaches.index') }}">Your Geocaches</a></li>
                    <li><a href="{{ route('geocaches.create') }}">Create Geocache</a></li>
                    <li><span class="text-lg">Hello, {{ Auth::user()->name }}!</span></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit">Logout</button>
                        </form>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>



{{--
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

--}}
