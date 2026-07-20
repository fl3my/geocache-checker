<x-layout>
    <div class="max-w-7xl mx-auto p-2">
        <p>Application used to generate links to verify coordinates for a geocache.</p>
        <p class="mt-4">To demo, please click the checker link below and try the demo answer, latitude: 50.3, longitude:4.3</p>
        <div class="flex justify-center mt-4">
            <a href="{{ url('/geocaches/' . $demoCache->id . '/check') }}">
                <img
                    src="{{ url('/geocaches/' . $demoCache->id . '/image') }}"
                    alt="Test"
                    width="150"
                >
            </a>
        </div>
        <p class="mt-4">To generate your own link, register for an account today!</p>
        <div class="flex justify-center mt-4">
            <a href="{{ route('register') }}" class="btn btn-primary text-white">Register</a></div>
    </div>
</x-layout>

