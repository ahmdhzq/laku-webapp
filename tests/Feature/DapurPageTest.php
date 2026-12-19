<?php

use App\Models\Umkm;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('membuka papan dapur untuk peran dapur dan owner', function (string $role) {
    $umkm = Umkm::factory()->create();
    $user = User::factory()->{$role}($umkm)->create();

    $this->actingAs($user)->get(route('dapur.index'))
        ->assertOk()
        ->assertSee('Dimasak')
        ->assertSee('Siap diambil')
        ->assertSee('Keluar');
})->with(['dapur', 'owner']);

it('menolak peran kasir dan tamu di papan dapur', function () {
    $kasir = User::factory()->kasir(Umkm::factory()->create())->create();

    $this->actingAs($kasir)->get(route('dapur.index'))->assertForbidden();
    auth()->logout();
    $this->get(route('dapur.index'))->assertRedirect(route('login'));
});
