<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PlaylistResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PlaylistController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $playlists = $request->user()
            ->playlists()
            ->with('tracks')
            ->orderBy('title')
            ->get();

        return PlaylistResource::collection($playlists);
    }
}
