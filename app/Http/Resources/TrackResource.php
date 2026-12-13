<?php

namespace App\Http\Resources;

use App\Models\Track;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

/**
 * @mixin Track
 */
class TrackResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'uuid' => $this->uuid,
            'title' => $this->title,
            'artist' => $this->artist,
            'music_url' => Storage::url($this->music),
            'image_url' => $this->image ? Storage::url($this->image) : null,
            'plays_count' => $this->plays_count,
            'play_count' => $this->whenPivotLoaded('playlist_track', fn () => $this->pivot->play_count),
        ];
    }
}
