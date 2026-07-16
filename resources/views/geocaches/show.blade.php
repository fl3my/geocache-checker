<x-layout>
    <h2>Show</h2>

    <p>Name: {{ $geocache->name }}</p>
    <p>GC Number: {{ $geocache->gc_number }}</p>
    <p>Latitude: {{ $geocache->latitude }}</p>
    <p>Longitude: {{ $geocache->longitude }}</p>
    <p>Radius (meters): {{ $geocache->radius_meters }}</p>
    <p>Max Attempts: {{ $geocache->max_attempts }}</p>
    <p>Cooldown (minutes): {{ $geocache->cooldown_minutes }}</p>
    <p>Successful attempts: {{ $geocache->successful_attempts }}</p>
    <p>Failed attempts: {{ $geocache->failed_attempts }}</p>

    @can('update', $geocache)
        <a href="{{ route('geocaches.edit', $geocache) }}">Edit</a>
    @endcan

    @can('delete', $geocache)
        <form method="POST" action="{{ route('geocaches.destroy', $geocache) }}">
            @csrf
            @method('DELETE')
            <button type="submit">Delete</button>
        </form>
    @endcan

    <p><a href="{{ route('geocaches.index') }}">Back to posts</a></p>
</x-layout>

