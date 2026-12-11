<?php

use App\Models\Track;
use Inertia\Testing\AssertableInertia as Assert;

it('displays the edit form for a track found by its uuid', function () {
    $track = Track::factory()->create();

    $this->get("/tracks/{$track->uuid}/edit")
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Tracks/Edit')
            ->where('track.uuid', $track->uuid));
});

it('returns 404 when the track id is used instead of the uuid', function () {
    $track = Track::factory()->create();

    $this->get("/tracks/{$track->id}/edit")->assertNotFound();
});

it('updates the title and artist of a track', function () {
    $track = Track::factory()->create();

    $this->put(route('tracks.update', $track), [
        'title' => 'Nouveau titre',
        'artist' => 'Nouvel artiste',
    ])->assertRedirect(route('tracks.index'));

    expect($track->fresh())
        ->title->toBe('Nouveau titre')
        ->artist->toBe('Nouvel artiste');
});

it('rejects an update with empty fields', function () {
    $track = Track::factory()->create(['title' => 'Titre original']);

    $this->put(route('tracks.update', $track), [
        'title' => '',
        'artist' => '',
    ])->assertSessionHasErrors(['title', 'artist']);

    expect($track->fresh()->title)->toBe('Titre original');
});
