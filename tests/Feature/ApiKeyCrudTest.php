<?php

use App\Models\ApiKey;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

it('redirects guests to the login page', function () {
    $this->get(route('api-keys.index'))->assertRedirect(route('login'));
});

it('lists only the api keys of the logged in user', function () {
    $user = User::factory()->create();
    $ownKey = ApiKey::factory()->for($user)->create();
    ApiKey::factory()->create();

    $this->actingAs($user)
        ->get(route('api-keys.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('ApiKeys/Index')
            ->has('apiKeys', 1)
            ->where('apiKeys.0.uuid', $ownKey->uuid)
            ->missing('apiKeys.0.key'));
});

it('displays the creation form', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('api-keys.create'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('ApiKeys/Create'));
});

it('creates an api key and shows the plain key only once', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)
        ->post(route('api-keys.store'), ['name' => 'Application mobile'])
        ->assertRedirect(route('api-keys.index'))
        ->assertSessionHas('plainKey');

    $plainKey = $response->getSession()->get('plainKey');
    $apiKey = $user->apiKeys()->sole();

    expect($apiKey->name)->toBe('Application mobile')
        ->and($plainKey)->toHaveLength(64)
        ->and($apiKey->getRawOriginal('key'))->toBe(hash('sha256', $plainKey));

    $this->get(route('api-keys.index'))
        ->assertInertia(fn (Assert $page) => $page->where('flash.plainKey', $plainKey));

    $this->get(route('api-keys.index'))
        ->assertInertia(fn (Assert $page) => $page->where('flash.plainKey', null));
});

it('ignores a user_id sent with the form', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();

    $this->actingAs($user)
        ->post(route('api-keys.store'), ['name' => 'Ma clé', 'user_id' => $otherUser->id]);

    expect($user->apiKeys()->count())->toBe(1)
        ->and($otherUser->apiKeys()->count())->toBe(0);
});

it('requires a name', function () {
    $this->actingAs(User::factory()->create())
        ->post(route('api-keys.store'), ['name' => ''])
        ->assertSessionHasErrors('name');

    expect(ApiKey::count())->toBe(0);
});

it('displays the edit form of its own api key', function () {
    $apiKey = ApiKey::factory()->create();

    $this->actingAs($apiKey->user)
        ->get(route('api-keys.edit', $apiKey))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('ApiKeys/Edit')
            ->where('apiKey.name', $apiKey->name)
            ->missing('apiKey.key'));
});

it('renames its own api key without changing the key', function () {
    $apiKey = ApiKey::factory()->create();
    $originalKey = $apiKey->key;

    $this->actingAs($apiKey->user)
        ->put(route('api-keys.update', $apiKey), ['name' => 'Nouveau nom', 'key' => 'piratage'])
        ->assertRedirect(route('api-keys.index'));

    expect($apiKey->fresh())
        ->name->toBe('Nouveau nom')
        ->key->toBe($originalKey);
});

it('deletes its own api key', function () {
    $apiKey = ApiKey::factory()->create();

    $this->actingAs($apiKey->user)
        ->delete(route('api-keys.destroy', $apiKey))
        ->assertRedirect(route('api-keys.index'));

    $this->assertModelMissing($apiKey);
});

it('forbids access to the api key of another user', function () {
    $apiKey = ApiKey::factory()->create();
    $otherUser = User::factory()->create();

    $this->actingAs($otherUser)->get(route('api-keys.edit', $apiKey))->assertForbidden();
    $this->actingAs($otherUser)->put(route('api-keys.update', $apiKey), ['name' => 'Volée'])->assertForbidden();
    $this->actingAs($otherUser)->delete(route('api-keys.destroy', $apiKey))->assertForbidden();

    expect($apiKey->fresh()->name)->not->toBe('Volée');
    $this->assertModelExists($apiKey);
});
