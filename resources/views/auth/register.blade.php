<x-layout>
    <form method="POST" action="{{ route('register.store') }}" class="w-full max-w-md mx-auto px-4 sm:px-6 rounded-box border-base-200 border-2 p-4 mt-5 md:mt-20">
        @csrf
        <fieldset class="fieldset">
            <h2 class="text-2xl font-bold text-center">Register</h2>
            <label class="label" for="name">Name</label>
            <input type="text" name="name" placeholder="Name" value="{{ old('name') }}"  class="input input-lg w-full" required />

            <label class="label" for="email">Email</label>
            <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" class="input input-lg w-full  @error('email') input-error @enderror" required />
            @error('email')
            <p class="text-error text-sm mt-1">{{ $message }}</p>
            @enderror

            <label class="label" for="password">Password</label>
            <input type="password" name="password" placeholder="Password" class="input input-lg w-full  @error('password') input-error @enderror" required />
            @error('password')
            <p class="text-error text-sm mt-1">{{ $message }}</p>
            @enderror

            <label class="label" for="password_confirmation">Password Confirmation</label>
            <input type="password" name="password_confirmation" placeholder="Confirm Password" class="input input-lg w-full" required />

            <button type="submit" class="btn btn-lg btn-primary text-white">Register</button>
        </fieldset>
        <div class="text-center mt-2">
            Already have an account? <a href="{{ route('login') }}" class="font-bold text-primary">Login</a>
        </div>
    </form>
</x-layout>
