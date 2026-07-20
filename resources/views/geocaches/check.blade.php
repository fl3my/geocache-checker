<x-layout>


    <form method="POST" action="{{ route('geocaches.check.attempt', $geocache) }}" class="w-full max-w-md mx-auto px-4 sm:px-6 rounded-box border-base-200 border-2 p-4 mt-5 md:mt-20" >
        @csrf
        <fieldset class="fieldset">
            <h2 class="text-2xl font-bold text-center">{{ $geocache->name }}</h2>

            <label class="label" for="longitude">Latitude</label>
            <input type="number" step="any" name="latitude" value="{{old('latitude')}}" class="input input-lg w-full @error('latitude') input-error @enderror"/>
            @error('latitude')
            <p class="text-error text-sm mt-1">{{ $message }}</p>
            @enderror

            <label class="label" for="longitude">Longitude</label>
            <input type="number" step="any" name="longitude" value="{{old('longitude')}}" class="input input-lg w-full @error('longitude') input-error @enderror"/>
            @error('longitude')
            <p class="text-error text-sm mt-1">{{ $message }}</p>
            @enderror

            <button type="submit" class="btn btn-lg bg-green-300">Check</button>
            @if (session('status'))
                <p class="text-2xl text-center">{{ session('status') }}</p>
            @endif
        </fieldset>
    </form>
</x-layout>
