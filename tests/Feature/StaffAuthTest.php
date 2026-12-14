<?php

use App\Enums\Role;
use App\Models\Umkm;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->password = Str::password(20);
    $this->umkm = Umkm::factory()->create();
});

function staff(Role $role, ?Umkm $umkm, string $password): User
{
    return User::factory()->create(['role' => $role, 'umkm_id' => $umkm?->id, 'password' => $password]);
}

it('menampilkan halaman masuk', function () {
    $this->get(route('login'))->assertOk()->assertSee('Masuk');
});

it('mengalihkan sesuai peran setelah masuk', function (Role $role, string $path) {
    $user = staff($role, $role === Role::Admin ? null : $this->umkm, $this->password);

    $this->post(route('login.store'), ['email' => $user->email, 'password' => $this->password])
        ->assertRedirect($path);

    $this->assertAuthenticatedAs($user);
})->with([
    [Role::Kasir, '/kasir'],
    [Role::Dapur, '/dapur'],
    [Role::Owner, '/kasir'],
    [Role::Admin, '/admin/warung'],
]);

it('menolak kredensial salah dengan pesan yang sama', function (bool $emailExists) {
    $user = staff(Role::Kasir, $this->umkm, $this->password);

    $this->from(route('login'))->post(route('login.store'), [
        'email' => $emailExists ? $user->email : 'tidak.ada@example.test',
        'password' => Str::password(20),
    ])->assertRedirect(route('login'))->assertSessionHasErrors(['email' => 'Email atau kata sandi salah.']);

    $this->assertGuest();
})->with([true, false]);

it('membatasi lima percobaan per menit', function () {
    $attempt = fn () => $this->from(route('login'))
        ->post(route('login.store'), ['email' => 'x@example.test', 'password' => 'salah']);

    foreach (range(1, 5) as $i) {
        $attempt()->assertSessionHasErrors(['email' => 'Email atau kata sandi salah.']);
    }

    $attempt()->assertRedirect(route('login'));

    $this->get(route('login'))->assertSee('Terlalu banyak percobaan masuk.');
});

it('keluar dan mengakhiri sesi', function () {
    $this->actingAs(staff(Role::Kasir, $this->umkm, $this->password))
        ->post(route('logout'))
        ->assertRedirect(route('login'));

    $this->assertGuest();
});

it('mengalihkan tamu dari halaman staf ke /masuk', function (string $path) {
    $this->get($path)->assertRedirect('/masuk');
})->with(['/kasir', '/dapur', '/owner/menu', '/admin/warung']);

it('memberi 403 untuk peran yang salah', function (Role $role, string $path) {
    $this->actingAs(staff($role, $this->umkm, $this->password))->get($path)->assertForbidden();
})->with([
    [Role::Dapur, '/kasir'],
    [Role::Kasir, '/dapur'],
    [Role::Kasir, '/owner/menu'],
    [Role::Owner, '/admin/warung'],
]);

it('mengalihkan staf yang sudah masuk dari halaman masuk', function () {
    $this->actingAs(staff(Role::Dapur, $this->umkm, $this->password))
        ->get(route('login'))
        ->assertRedirect('/dapur');
});
