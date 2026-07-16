<x-layout>
    <h2>{{ $geocache->name }}</h2>

    @if (session('status'))
        <p>{{ session('status') }}</p>
    @endif

    <form method="POST" action="{{ route('geocaches.check.attempt', $geocache) }}">
        @csrf
        <input type="number" step="any" name="latitude" value="{{old('latitude')}}" />
        <input type="number" step="any" name="longitude" value="{{old('longitude')}}" />
        <button type="submit">Check</button>
    </form>
</x-layout>
