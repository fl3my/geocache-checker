<x-layout>
    <h2>Register</h2>

    @if ($errors->any())
        <div>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf
        <input type="text" name="name" placeholder="Name" value="{{ old('name') }}" required />
        <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required />
        <input type="password" name="password" placeholder="Password" required />
        <input type="password" name="password_confirmation" placeholder="Confirm Password" required />
        <button type="submit">Register</button>
    </form>

    <div>
        Already have an account? <a href="{{ route('login') }}">Login</a>
    </div>

</x-layout>
