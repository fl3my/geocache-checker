<x-layout>
    <h2>Index</h2>

    @if (session('status'))
        <p>{{session('status')}}</p>
    @endif

    @forelse ($geocaches as $geocache)
        <p>
            <a href="{{ route('geocaches.show', $geocache) }}">
                {{ $geocache->name }}
            </a>
        </p>
    @empty
        <p>No posts yet.</p>
    @endforelse

    {{$geocaches->links()}}
</x-layout>
