<?php

use App\Models\Menu;
use App\Models\Umkm;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('menampilkan menu per kategori dan menandai menu habis', function () {
    $umkm = Umkm::factory()->open()->create();
    Menu::factory()->for($umkm)->bestSeller()->create(['name' => 'Nasi Contoh', 'price' => 18000]);
    Menu::factory()->for($umkm)->soldOut()->create(['name' => 'Es Contoh', 'category' => 'minuman']);

    $this->get(route('umkm.show', $umkm))
        ->assertOk()
        ->assertSeeInOrder(['Terlaris', 'Nasi Contoh', 'Makanan', 'Minuman', 'Es Contoh', 'Habis'])
        ->assertSee('Rp18.000')
        ->assertSee('Es Contoh tidak bisa ditambahkan')
        ->assertSee('Kirim ke kasir');
});

it('menonaktifkan pemesanan saat warung tutup', function () {
    $umkm = Umkm::factory()->closed()->create();
    Menu::factory()->for($umkm)->create();

    $this->get(route('umkm.show', $umkm))
        ->assertOk()
        ->assertSee('Warung sedang tidak menerima pesanan')
        ->assertDontSee('Kirim ke kasir');
});

it('memberi 404 untuk warung tidak aktif', function () {
    $this->get(route('umkm.show', Umkm::factory()->inactive()->create()))->assertNotFound();
});
