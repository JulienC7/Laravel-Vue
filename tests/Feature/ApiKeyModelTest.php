<?php

use App\Models\ApiKey;
use App\Models\User;

it('generates a uuid when created', function () {
    $user = User::factory()->create();

    $apiKey = $user->apiKeys()->create(['name' => 'Ma clé', 'key' => ApiKey::generateKey()]);

    expect($apiKey->uuid)->toBeString()->not->toBeEmpty()
        ->and($apiKey->user->is($user))->toBeTrue();
});

it('generates a different random key each time', function () {
    expect(ApiKey::generateKey())->toHaveLength(64)
        ->not->toBe(ApiKey::generateKey());
});

it('stores only the hash of the key', function () {
    $apiKey = ApiKey::factory()->create(['key' => 'ma-cle-en-clair']);

    $this->assertDatabaseMissing('api_keys', ['key' => 'ma-cle-en-clair']);
    $this->assertDatabaseHas('api_keys', ['id' => $apiKey->id, 'key' => hash('sha256', 'ma-cle-en-clair')]);
});

it('finds an api key from its plain text value', function () {
    $apiKey = ApiKey::factory()->create(['key' => 'ma-cle-en-clair']);

    expect(ApiKey::findByPlainKey('ma-cle-en-clair')->is($apiKey))->toBeTrue()
        ->and(ApiKey::findByPlainKey('mauvaise-cle'))->toBeNull()
        ->and(ApiKey::findByPlainKey(hash('sha256', 'ma-cle-en-clair')))->toBeNull();
});

it('never serializes the key', function () {
    expect(ApiKey::factory()->create()->toArray())->not->toHaveKey('key');
});

it('deletes the api keys with their user', function () {
    $apiKey = ApiKey::factory()->create();

    $apiKey->user->delete();

    $this->assertModelMissing($apiKey);
});
