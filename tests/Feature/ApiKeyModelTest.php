<?php

use App\Models\ApiKey;
use App\Models\User;

it('generates a uuid and a random key when created', function () {
    $user = User::factory()->create();

    $apiKey = $user->apiKeys()->create(['name' => 'Ma clé']);

    expect($apiKey->uuid)->toBeString()->not->toBeEmpty()
        ->and($apiKey->key)->toHaveLength(64)
        ->and($apiKey->user->is($user))->toBeTrue();
});

it('generates a different key each time', function () {
    $user = User::factory()->create();

    $first = $user->apiKeys()->create(['name' => 'Clé 1']);
    $second = $user->apiKeys()->create(['name' => 'Clé 2']);

    expect($first->key)->not->toBe($second->key);
});

it('deletes the api keys with their user', function () {
    $apiKey = ApiKey::factory()->create();

    $apiKey->user->delete();

    $this->assertModelMissing($apiKey);
});
