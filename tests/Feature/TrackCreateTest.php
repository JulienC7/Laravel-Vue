<?php

use App\Models\Track;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;

it('displays the track creation form', function () {
    $this->get(route('tracks.create'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('Tracks/Create'));
});

it('stores a track with its files and redirects to the list', function () {
    Storage::fake();

    $this->post(route('tracks.store'), [
        'title' => 'Ma chanson',
        'artist' => 'Mon artiste',
        'image' => UploadedFile::fake()->image('cover.jpg'),
        'music' => UploadedFile::fake()->create('song.mp3', 500, 'audio/mpeg'),
    ])->assertRedirect(route('tracks.index'));

    $track = Track::sole();

    expect($track->title)->toBe('Ma chanson')
        ->and($track->artist)->toBe('Mon artiste')
        ->and($track->uuid)->toStartWith('trk-');

    Storage::disk()->assertExists([$track->music, $track->image]);
});

it('stores a track without image', function () {
    Storage::fake();

    $this->post(route('tracks.store'), [
        'title' => 'Ma chanson',
        'artist' => 'Mon artiste',
        'music' => UploadedFile::fake()->create('song.mp3', 500, 'audio/mpeg'),
    ])->assertRedirect(route('tracks.index'));

    expect(Track::sole()->image)->toBeNull();
});

it('rejects an invalid track', function () {
    Storage::fake();

    $this->post(route('tracks.store'), [
        'title' => '',
        'artist' => '',
        'image' => UploadedFile::fake()->create('notes.pdf', 10, 'application/pdf'),
        'music' => UploadedFile::fake()->create('song.txt', 10, 'text/plain'),
    ])->assertSessionHasErrors(['title', 'artist', 'image', 'music']);

    expect(Track::count())->toBe(0);
});
