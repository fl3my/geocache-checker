<x-layout>
    <h2>Show</h2>

    <p><strong>Name:</strong> {{ $geocache->name }}</p>
    <p><strong>GC Number:</strong> {{ $geocache->gc_number }}</p>
    <p><strong>Latitude:</strong> {{ $geocache->latitude }}</p>
    <p><strong>Longitude:</strong> {{ $geocache->longitude }}</p>
    <p><strong>Radius (meters):</strong> {{ $geocache->radius_meters }}</p>
    <p><strong>Max Attempts:</strong> {{ $geocache->max_attempts }}</p>
    <p><strong>Cooldown (minutes):</strong> {{ $geocache->cooldown_minutes }}</p>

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

