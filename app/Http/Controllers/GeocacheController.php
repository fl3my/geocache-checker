<?php

namespace App\Http\Controllers;

use App\Models\Geocache;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\Request;

class GeocacheController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    use AuthorizesRequests;

    public function index()
    {
        $geocaches = Geocache::with('user')->latest()->paginate(10);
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
            'name' => 'required',
            'gc_number' => 'required',
            'latitude' => 'required',
            'longitude' => 'required',
            'radius_meters' => 'required',
            'max_attempts' => 'required',
            'cooldown_minutes' => 'required',
        ]);

        $request->user()->geocaches()->create($validated);

        return redirect()->route('geocaches.index')->with('status', 'Geocache created!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Geocache $geocache)
    {
        return view('geocaches.show', compact('geocache'));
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
            'name' => 'required',
            'gc_number' => 'required',
            'latitude' => 'required',
            'longitude' => 'required',
            'radius_meters' => 'required',
            'max_attempts' => 'required',
            'cooldown_minutes' => 'required',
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
}
