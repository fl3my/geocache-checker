<x-layout>
    <h2>Edit</h2>

    @if ($errors->any())
        <div>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('geocaches.update', $geocache) }}">
        @csrf
        @method("PUT")
        <input type="text" name="name" placeholder="Name" value="{{ old('name', $geocache->name) }}" required />
        <input type="text" name="gc_number" placeholder="GC Number" value="{{ old('name', $geocache->gc_number) }}" required />
        <input type="number" step="any" name="latitude" placeholder="Latitude" value="{{ old('name', $geocache->latitude) }}" required />
        <input type="number" step="any" name="longitude" placeholder="Longitude" value="{{ old('name', $geocache->longitude) }}" required />
        <input type="number" name="radius_meters" placeholder="Radius Meters" value="{{ old('name', $geocache->radius_meters) }}" required />
        <input type="number" name="max_attempts" placeholder="Max Attempts" value="{{ old('name', $geocache->max_attempts) }}" required />
        <input type="number" name="cooldown_minutes" placeholder="Cooldown Minutes" value="{{ old('name', $geocache->cooldown_minutes) }}" required />
        <button type="submit">Update</button>
    </form>
</x-layout>
