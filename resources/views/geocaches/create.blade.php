<x-layout>
    <h2>Create</h2>

    @if ($errors->any())
        <div>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('geocaches.store') }}">
        @csrf
        <input type="text" name="name" placeholder="Name" value="{{ old('name') }}" required />
        <input type="text" name="gc_number" placeholder="GC Number" value="{{ old('gc_number') }}" required />
        <input type="number" step="any" name="latitude" placeholder="Latitude" value="{{ old('latitude') }}" required />
        <input type="number" step="any" name="longitude" placeholder="Longitude" value="{{ old('longitude') }}" required />
        <input type="number" name="radius_meters" placeholder="Radius Meters" value="{{ old('radius_meters') }}" required />
        <input type="number" name="max_attempts" placeholder="Max Attempts" value="{{ old('max_attempts') }}" required />
        <input type="number" name="cooldown_minutes" placeholder="Cooldown Minutes" value="{{ old('cooldown_minutes') }}" required />
        <button type="submit">Create</button>
    </form>
</x-layout>
