<x-layout>
    <p>Back to<a href="{{ route('geocaches.index') }}" class="text-primary"> geocaches</a></p>
    <form method="POST" action="{{ route('geocaches.update', $geocache) }}" class="w-full max-w-md mx-auto px-4 sm:px-6 rounded-box border-base-200 border-2 p-4 mt-5 md:mt-20">
        @csrf
        @method("PUT")
        <fieldset class="fieldset">
            <h2 class="text-2xl font-bold text-center">Edit</h2>
            <label class="label" for="name">Name</label>
            <input type="text" name="name" placeholder="Name" value="{{ old('name', $geocache->name) }}" required class="input input-lg w-full  @error('name') input-error @enderror"/>
            @error('name')
            <p class="text-error text-sm mt-1">{{ $message }}</p>
            @enderror

            <label class="label" for="gc_number">GC Number</label>
            <input type="text" name="gc_number" placeholder="GC Number" value="{{ old('gc_number', $geocache->gc_number) }}" required class="input input-lg w-full  @error('gc_number') input-error @enderror" />
            @error('gc_number')
            <p class="text-error text-sm mt-1">{{ $message }}</p>
            @enderror

            <label class="label" for="latitude">Latitude</label>
            <input type="number" step="any" name="latitude" placeholder="Latitude" value="{{ old('latitude', $geocache->latitude) }}" required class="input input-lg w-full  @error('latitude') input-error @enderror" />
            @error('latitude')
            <p class="text-error text-sm mt-1">{{ $message }}</p>
            @enderror

            <label class="label" for="longitude">Longitude</label>
            <input type="number" step="any" name="longitude" placeholder="Longitude" value="{{ old('longitude', $geocache->longitude) }}" required class="input input-lg w-full  @error('longitude') input-error @enderror" />
            @error('longitude')
            <p class="text-error text-sm mt-1">{{ $message }}</p>
            @enderror

            <label class="label" for="radius_meters">Radius (meters)</label>
            <select name="radius_meters" id="radius_meters" class="select select-lg w-full @error('radius_meters') select-error @enderror">
                <option value="" disabled {{ (string) old('radius_meters', $geocache->radius_meters) ? 'selected' : '' }}>Choose a radius</option>
                <option value="0" {{ (string) old('radius_meters', $geocache->radius_meters) === '0' ? 'selected' : '' }}>0m (Exact)</option>
                <option value="10" {{ (string) old('radius_meters', $geocache->radius_meters)=== '10' ? 'selected' : '' }}>10m</option>
                <option value="100" {{ (string) old('radius_meters', $geocache->radius_meters) === '100' ? 'selected' : '' }}>100m</option>
            </select>
            @error('radius_meters')
            <p class="text-error text-sm mt-1">{{ $message }}</p>
            @enderror

            <label class="label" for="max_attempts">Max Attempts</label>
            <input type="number" name="max_attempts" placeholder="Max Attempts" value="{{ old('max_attempts', $geocache->max_attempts) }}" required class="input input-lg w-full  @error('max_attempts') input-error @enderror" />
            @error('max_attempts')
            <p class="text-error text-sm mt-1">{{ $message }}</p>
            @enderror

            <label class="label" for="cooldown_minutes">Cooldown (minutes)</label>
            <input type="number" name="cooldown_minutes" placeholder="Cooldown Minutes" value="{{ old('cooldown_minutes', $geocache->cooldown_minutes) }}" required class="input input-lg w-full  @error('cooldown_minutes') input-error @enderror"/>
            @error('cooldown_minutes')
            <p class="text-error text-sm mt-1">{{ $message }}</p>
            @enderror

            <button type="submit" class="btn btn-lg btn-primary text-white">Create</button>
        </fieldset>
    </form>
</x-layout>
