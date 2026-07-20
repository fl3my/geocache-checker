<x-layout>

    <div class="flex justify-between mt-2 align">
        <p>Back to<a href="{{ route('geocaches.index') }}" class="text-primary"> geocaches</a></p>

        <div class="flex">
        @can('update', $geocache)
            <a href="{{ route('geocaches.edit', $geocache) }}" class="btn mr-2">Edit</a>
        @endcan

        @can('delete', $geocache)
            <form method="POST" action="{{ route('geocaches.destroy', $geocache) }}" >
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-error">Delete</button>
            </form>
        @endcan
        </div>
    </div>


    <div class="w-full max-w-md mx-auto px-4 sm:px-6 rounded-box border-base-200 border-2 p-4 mt-2 md:mt-20">
        <h2 class="text-2xl text-center">{{ $geocache->name }}</h2>
        <p>GC Number: {{ $geocache->gc_number }}</p>

        <p>Latitude: {{ $geocache->latitude }}</p>
        <p>Longitude: {{ $geocache->longitude }}</p>

        <p>Radius (meters): {{ $geocache->radius_meters }}</p>
        <p>Max Attempts: {{ $geocache->max_attempts }}</p>
        <p>Cooldown (minutes): {{ $geocache->cooldown_minutes }}</p>

        <p>Successful attempts: {{ $geocache->successful_attempts }}</p>
        <p>Failed attempts: {{ $geocache->failed_attempts }}</p>
    </div>

    <div x-data="{
    copied: false,
    text: @js($html)}">
        <p>Copy the link below to add a link to the checker for your cache page</p>
        <textarea
            x-model="text"
            readonly
            rows="6"
            class="textarea textarea-bordered w-full font-mono"
        ></textarea>
        <button
            class="btn"
            :class="copied ? 'btn-success' : 'btn-primary'"
            @click="
                navigator.clipboard.writeText(text);
                copied = true;
                setTimeout(() => copied = false, 2000);
            "
        >
            <span x-show="!copied">Copy</span>
            <span x-show="copied">Copied</span>
        </button>
    </div>

    <a href="{{route('geocaches.show', $geocache) . '/check'}}" class="btn">Test check page</a>
</x-layout>

