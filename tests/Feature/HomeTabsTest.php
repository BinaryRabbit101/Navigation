<?php

use App\Models\User;
use App\Models\Website;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;

uses(RefreshDatabase::class);

test('cards are sorted into the mini-pc and live tabs by their url', function () {
    Website::create(['title' => 'Tailnet', 'url' => 'https://minipc.jackal-hippocampus.ts.net:444', 'sort_order' => 1]);
    Website::create(['title' => 'LAN', 'url' => 'http://192.168.0.164:96/dead-quiet/index.html', 'sort_order' => 2]);
    Website::create(['title' => 'Public', 'url' => 'https://kitchen.thecorgisquad.com', 'sort_order' => 3]);

    $this->get(route('home'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Welcome')
            ->has('sites', 3)
            ->where('sites.0.location', 'minipc')
            ->where('sites.1.location', 'minipc')
            ->where('sites.2.location', 'live'));
});

test('a mini-pc card with a public twin is marked testing only', function () {
    Website::create(['title' => 'Cooking Pantry', 'url' => 'https://minipc.jackal-hippocampus.ts.net:461/', 'sort_order' => 1]);
    Website::create(['title' => 'Hearth', 'url' => 'https://minipc.jackal-hippocampus.ts.net:464', 'sort_order' => 2]);
    Website::create(['title' => 'Cooking Pantry (public site)', 'url' => 'https://kitchen.thecorgisquad.com', 'sort_order' => 3]);

    $this->get(route('home'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('sites.0.live_url', 'https://kitchen.thecorgisquad.com')
            ->where('sites.1.live_url', null)
            ->where('sites.2.live_url', null));
});

test('a card whose tab is playroom sits on the playroom tab whatever its url', function () {
    Website::create(['title' => 'Newest First', 'url' => 'http://192.168.0.164:133', 'sort_order' => 1, 'tab' => 'playroom']);
    Website::create(['title' => 'Hearth', 'url' => 'http://192.168.0.164:107', 'sort_order' => 2]);

    $this->get(route('home'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('sites.0.location', 'playroom')
            ->where('sites.0.live_url', null)
            ->where('sites.1.location', 'minipc'));
});

test('nav:card adds a playroom card and moves an existing one', function () {
    $card = Website::create(['title' => 'Newest First', 'url' => 'http://192.168.0.164:133']);

    $this->artisan('nav:card', ['--id' => $card->id])->assertSuccessful();
    expect($card->fresh()->location)->toBe('playroom');

    $this->artisan('nav:card', ['--id' => $card->id, '--tab' => 'auto'])->assertSuccessful();
    expect($card->fresh()->location)->toBe('minipc');

    $this->artisan('nav:card', ['--add' => true, '--title' => 'Thing', '--url' => 'http://192.168.0.164:140', '--description' => 'Made by Calix'])
        ->assertSuccessful();
    $new = Website::where('title', 'Thing')->firstOrFail();
    expect($new->location)->toBe('playroom')->and($new->description)->toBe('Made by Calix');

    $this->artisan('nav:card', ['--id' => 9999])->assertFailed();
    $this->artisan('nav:card', ['--add' => true])->assertFailed();
});

test('a signed-in user can put a card on the playroom tab from the form', function () {
    $this->actingAs(User::factory()->create());

    $this->post(route('sites.store'), ['title' => 'Toy', 'url' => 'http://192.168.0.164:141', 'tab' => 'playroom'])
        ->assertRedirect(route('sites.index'));
    expect(Website::where('title', 'Toy')->first()->location)->toBe('playroom');

    $this->post(route('sites.store'), ['title' => 'Bad', 'url' => 'http://192.168.0.164:142', 'tab' => 'nope'])
        ->assertSessionHasErrors('tab');
});
