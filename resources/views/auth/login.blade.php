<x-layout>
    <form method="POST" action="{{ route('login.store') }}" class="w-full max-w-md mx-auto px-4 sm:px-6 rounded-box border-base-200 border-2 p-4 mt-5 md:mt-20">
        @csrf
        <fieldset class="fieldset">
            <h2 class="text-2xl font-bold text-center">Login</h2>
            <label class="label" for="email">Email</label>
            <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" class="input input-lg w-full  @error('email') input-error @enderror" required />
            @error('email')
            <p class="text-error text-sm mt-1">{{ $message }}</p>
            @enderror
            <label class="label" for="password">Password</label>
            <input type="password" name="password" placeholder="Password" class="input input-lg w-full  @error('email') input-error @enderror" required />
            @error('password')
            <p class="text-error text-sm mt-1">{{ $message }}</p>
            @enderror
            <button type="submit" class="btn btn-lg btn-primary text-white">Login</button>
        </fieldset>
        <div class="text-center mt-2">
            Don't have an account? <a href="{{ route('register') }}" class="font-bold text-primary">Register</a>
        </div>
    </form>

</x-layout>
