<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTrackRequest;
use App\Http\Requests\UpdateTrackRequest;
use App\Models\Track;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class TrackController extends Controller
{
    public function index()
    {
        $tracks = Track::all();

        return Inertia::render('Tracks/Index', [
            'tracks' => $tracks,
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Tracks/Create');
    }

    public function store(StoreTrackRequest $request): RedirectResponse
    {
        $uuid = 'trk-'.Str::uuid();

        $musicPath = $request->file('music')->storeAs(
            'tracks/musics',
            $uuid.'.'.$request->file('music')->extension(),
        );

        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->storeAs(
                'tracks/images',
                $uuid.'.'.$request->file('image')->extension(),
            );
        }

        Track::create([
            'uuid' => $uuid,
            'title' => $request->validated('title'),
            'artist' => $request->validated('artist'),
            'music' => $musicPath,
            'image' => $imagePath,
        ]);

        return redirect()->route('tracks.index');
    }

    public function edit(Track $track): Response
    {
        return Inertia::render('Tracks/Edit', [
            'track' => $track,
        ]);
    }

    public function update(UpdateTrackRequest $request, Track $track): RedirectResponse
    {
        $track->update($request->validated());

        return redirect()->route('tracks.index');
    }
}
