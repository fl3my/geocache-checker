<x-layout>
    <div class="max-w-7xl mx-auto">
        @if (session('status'))
            <p class="p-2 m-2 rounded-box bg-green-300">{{session('status')}}</p>
        @endif

            <div class="overflow-x-auto">
                <table class="table">
                    <thead>
                    <tr>
                        <th>Name</th>
                        <th>GC Number</th>
                        <th>Options</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse ($geocaches as $geocache)
                        <tr>
                            <td>{{ $geocache->name }}</td>
                            <td>Quality Control Specialist</td>
                            <td class="flex">
                                <a href="{{ route('geocaches.show', $geocache) }}" class="btn">
                                    Details
                                </a>
                                <a href="{{ route('geocaches.edit', $geocache) }}" class="btn btn-info">
                                    Edit
                                </a>
                            </td>
                        </tr>
                    @empty
                        <p>No posts yet.</p>
                    @endforelse

                    </tbody>
                </table>
            </div>


        {{$geocaches->links()}}
    </div>
</x-layout>
