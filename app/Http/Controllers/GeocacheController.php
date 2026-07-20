<?php

namespace App\Http\Controllers;

use App\Images\Transformations\AddText;
use App\Models\Geocache;
use App\Services\GeocacheLocationService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Image;
use Intervention\Image\Alignment;

class GeocacheController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    use AuthorizesRequests;

    public function index()
    {
        $geocaches = auth()->user()->geocaches()->latest()->paginate(10);
        return view('geocaches.index', compact('geocaches'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('geocaches.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'gc_number' => ['required', 'string', 'regex:/^GC[A-Z0-9]+$/i'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'radius_meters' => ['required', 'integer', 'min:0', 'max:1000'],
            'max_attempts' => ['required', 'integer', 'min:1', 'max:99'],
            'cooldown_minutes' => ['required', 'integer', 'min:0', 'max:1440'],
        ]);

        $request->user()->geocaches()->create($validated);

        return redirect()->route('geocaches.index')->with('status', 'Geocache created!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Geocache $geocache)
    {
        $url = route('geocaches.show', $geocache);

        $html = '<a href="' . $url . '/check' . '"><img src="' . $url . '/image" alt="' . e($geocache->name) . '" width="150"></a>';

        return view('geocaches.show', compact('geocache', 'html'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Geocache $geocache)
    {
        $this->authorize('update', $geocache);
        return view('geocaches.edit', compact('geocache'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Geocache $geocache)
    {
        $this->authorize('update', $geocache);

        // Add props
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'gc_number' => ['required', 'string', 'regex:/^GC[A-Z0-9]+$/i'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'radius_meters' => ['required', 'integer', 'min:0', 'max:1000'],
            'max_attempts' => ['required', 'integer', 'min:1', 'max:99'],
            'cooldown_minutes' => ['required', 'integer', 'min:0', 'max:1440'],
        ]);

        $geocache->update($validated);

        return redirect()->route('geocaches.show', $geocache)->with('status', 'Geocache updated!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Geocache $geocache)
    {
        $this->authorize('delete', $geocache);

        $geocache->delete();

        return redirect()->route('geocaches.index')->with('status', 'Geocache deleted!');
    }

    /**
     * Return the check coordinate form
     */
    public function check(Geocache $geocache) {
        return view('geocaches.check', compact('geocache'));
    }

    /**
     * Check if the guests coordinates are correct
     */
    public function checkAttempt(Request $request, Geocache $geocache, GeocacheLocationService $locationService) {

        $validated = $request->validate([
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
        ]);

        // Set a cache key for the request
        $key = "geocache_attempts:". $request->ip() . ':' . $geocache->id;

        // Get the number attempts for the cache key
        $attempts = Cache::get($key, 0);

        // If the number of attempts are over than what the cache owner has set
        if ($attempts >= $geocache->max_attempts) {
            return back()->with(
                'status',
                "No attempts remaining. Try again later."
            );
        }

        // Add the attempt to the cache
        Cache::put($key, $attempts + 1, now()->addMinutes($geocache->cooldown_minutes));

        // Check if in radius
        $found = $locationService->isWithinRadius($geocache, $validated['latitude'], $validated['longitude']);

        // If correct return success
        if ($found) {
            Cache::forget($key);

            $geocache->increment('successful_attempts');

            return back()->with('status', 'Success! your coordinates are correct!');
        }

        $geocache->increment('failed_attempts');

        // Return the amount of attempts left
        $remaining = $geocache->max_attempts - ($attempts + 1);

        return back()->with('status', "Fail! your coordinates are wrong! {$remaining} attempts remaining.");
    }

    public function image(Geocache $geocache) {

        $correct = $geocache->successful_attempts;
        $incorrect = $geocache->failed_attempts;

        $path = public_path('images/medium.jpg');
        if (!file_exists($path)) {
            abort(500, "File not found at: $path");
        }

        $image = Image::fromPath(public_path('images/medium.jpg'))
            ->resize(400,200)
            ->transform(new AddText($correct, size:64, color:"#008000", margin:30))
            ->transform(new AddText($incorrect, horizontal: Alignment::RIGHT, size:64, color:"#FF0000", margin:30))
            ->transform(new AddText("Check\nCoords", Alignment::CENTER, size:42, color:"#000000"));

        return response($image ->  toJpeg()->toBytes(), 200)->header('Content-Type', 'image/jpeg');
    }
}
