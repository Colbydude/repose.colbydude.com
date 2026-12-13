<?php

use App\Models\ArchipelagoGame;
use App\Models\User;
use App\Services\SteamGridDBAPIService;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    config(['services.discord.admin_ids' => ['123456789012345678']]);
});

it('shows only unlinked games to authenticated users', function () {
    $user = User::factory()->create(['discord_id' => '123456789012345678']);
    $unlinkedGame = ArchipelagoGame::create(['archipelago_name' => 'A Link to the Past']);

    ArchipelagoGame::create([
        'archipelago_name' => 'Linked Game',
        'official_name' => 'Linked Game',
        'steamgrid_id' => '123',
    ]);

    $this->actingAs($user)
        ->get(route('archipelago.games.associate'))
        ->assertOk()
        ->assertDontSee('name="csrf-token"')
        ->assertInertia(
            fn (Assert $page) => $page
                ->component('archipelago/games/Associate')
                ->has('games', 1)
                ->where('games.0.id', $unlinkedGame->id)
                ->where('games.0.name', 'A Link to the Past')
        );
});

it('searches SteamGridDB and includes a boxart preview', function () {
    config(['services.steamgriddb.key' => 'test-key']);

    $user = User::factory()->create(['discord_id' => '123456789012345678']);
    $game = ArchipelagoGame::create(['archipelago_name' => 'A Link to the Past']);
    $data = collect(range(1, 12))->map(fn ($id) => [
        'id' => $id,
        'name' => "Game {$id}",
    ])->all();

    Http::fake([
        'www.steamgriddb.com/api/v2/search/autocomplete/*' => Http::response([
            'data' => $data,
        ]),
        'www.steamgriddb.com/api/v2/grids/game/*' => Http::response([
            'data' => [['thumb' => 'https://example.test/boxart.png']],
        ]),
    ]);

    $this->actingAs($user)
        ->getJson(route('archipelago.games.steamgrid-search', [
            'game' => $game,
            'query' => 'Zelda',
        ]))
        ->assertOk()
        ->assertJsonCount(count($data), 'results')
        ->assertJsonPath('results.0.name', 'Game 1')
        ->assertJsonPath('results.0.boxartUrl', 'https://example.test/boxart.png');
});

it('surfaces SteamGridDB API failures instead of returning empty results', function () {
    config(['services.steamgriddb.key' => 'test-key']);

    Http::fake([
        'www.steamgriddb.com/api/v2/search/autocomplete/*' => Http::response([], 503),
    ]);

    expect(fn () => app(SteamGridDBAPIService::class)->searchGame('Zelda'))
        ->toThrow(RequestException::class);
});

it('saves the selected SteamGridDB game and title', function () {
    $user = User::factory()->create(['discord_id' => '123456789012345678']);
    $game = ArchipelagoGame::create(['archipelago_name' => 'A Link to the Past']);

    $this->actingAs($user)
        ->post(route('archipelago.games.associate.update', $game), [
            'steamgrid_id' => '123',
            'official_name' => 'The Legend of Zelda: A Link to the Past',
        ])
        ->assertRedirect(route('archipelago.games.associate'));

    expect($game->fresh())
        ->steamgrid_id->toBe('123')
        ->official_name->toBe('The Legend of Zelda: A Link to the Past');
});

it('requires authentication to access the association page', function () {
    $this->get(route('archipelago.games.associate'))
        ->assertRedirect(route('login'));
});

it('denies non-admins access to every association endpoint', function () {
    $user = User::factory()->create(['discord_id' => '987654321098765432']);
    $game = ArchipelagoGame::create(['archipelago_name' => 'A Link to the Past']);

    Http::fake();

    $this->actingAs($user)
        ->get(route('archipelago.games.associate'))
        ->assertForbidden();

    $this->actingAs($user)
        ->getJson(route('archipelago.games.steamgrid-search', [
            'game' => $game,
            'query' => 'Zelda',
        ]))
        ->assertForbidden();

    $this->actingAs($user)
        ->post(route('archipelago.games.associate.update', $game), [
            'steamgrid_id' => '123',
            'official_name' => 'The Legend of Zelda',
        ])
        ->assertForbidden();

    Http::assertNothingSent();
    expect($game->fresh()->steamgrid_id)->toBeNull();
});
