<?php

use App\Models\ApiKey;
use App\Models\Playlist;
use App\Models\Track;
use App\Models\User;

it('rejects a request without x-api-key header', function () {
    $this->getJson('/api/playlists')
        ->assertUnauthorized()
        ->assertJsonPath('message', 'Clé API manquante : ajoutez le header x-api-key.');
});

it('rejects an unknown api key', function () {
    ApiKey::factory()->create();

    $this->getJson('/api/playlists', ['x-api-key' => 'cle-inexistante'])
        ->assertUnauthorized()
        ->assertJsonPath('message', 'Clé API invalide.');
});

it('returns the playlists of the key owner with their tracks', function () {
    $apiKey = ApiKey::factory()->create();
    $playlist = Playlist::factory()->for($apiKey->user)->create(['title' => 'Ma playlist']);
    $track = Track::factory()->create();
    $playlist->tracks()->attach($track, ['play_count' => 12]);

    $this->getJson('/api/playlists', ['x-api-key' => $apiKey->key])
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.slug', $playlist->slug)
        ->assertJsonPath('data.0.title', 'Ma playlist')
        ->assertJsonPath('data.0.tracks.0.uuid', $track->uuid)
        ->assertJsonPath('data.0.tracks.0.title', $track->title)
        ->assertJsonPath('data.0.tracks.0.play_count', 12);
});

it('does not return the playlists of other users', function () {
    $apiKey = ApiKey::factory()->create();
    Playlist::factory()->for(User::factory())->create();

    $this->getJson('/api/playlists', ['x-api-key' => $apiKey->key])
        ->assertOk()
        ->assertJsonCount(0, 'data');
});

it('stops working once the api key is deleted', function () {
    $apiKey = ApiKey::factory()->create();
    $key = $apiKey->key;
    $apiKey->delete();

    $this->getJson('/api/playlists', ['x-api-key' => $key])->assertUnauthorized();
});
