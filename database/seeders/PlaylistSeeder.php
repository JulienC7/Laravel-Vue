<?php

namespace Database\Seeders;

use App\Models\Playlist;
use App\Models\Track;
use App\Models\User;
use Illuminate\Database\Seeder;

class PlaylistSeeder extends Seeder
{
    /**
     * Give each user a few playlists filled with random tracks.
     */
    public function run(): void
    {
        $tracks = Track::all();

        User::all()->each(function (User $user) use ($tracks): void {
            Playlist::factory(3)->for($user)->create()->each(function (Playlist $playlist) use ($tracks): void {
                $playlist->tracks()->attach(
                    $tracks->random(min(5, $tracks->count()))->mapWithKeys(fn (Track $track) => [
                        $track->id => ['play_count' => fake()->numberBetween(0, 500)],
                    ]),
                );
            });
        });
    }
}
