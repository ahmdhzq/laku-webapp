<?php

use App\Models\Order;
use App\Models\Umkm;
use App\Services\PaymentCodeGenerator;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    // Satu digit supaya ruang kodenya kecil dan tabrakan bisa dipaksa.
    config()->set('laku.payment_code_digits', 1);
    $this->umkm = Umkm::factory()->create();
});

it('berformat P- diikuti digit sesuai konfigurasi', function () {
    config()->set('laku.payment_code_digits', 4);

    expect(app(PaymentCodeGenerator::class)->generate($this->umkm->id, today()))->toMatch('/^P-\d{4}$/');
});

it('tidak mengulang kode pada warung dan hari yang sama', function () {
    foreach (range(0, 8) as $digit) {
        Order::factory()->for($this->umkm)->create(['payment_code' => "P-{$digit}"]);
    }

    expect(app(PaymentCodeGenerator::class)->generate($this->umkm->id, today()))->toBe('P-9');
});

it('boleh memakai kode yang sama di warung lain atau hari lain', function () {
    foreach (range(0, 9) as $digit) {
        Order::factory()->for($this->umkm)->create(['payment_code' => "P-{$digit}"]);
    }
    $generator = app(PaymentCodeGenerator::class);

    expect($generator->generate(Umkm::factory()->create()->id, today()))->toMatch('/^P-\d$/')
        ->and($generator->generate($this->umkm->id, today()->addDay()))->toMatch('/^P-\d$/');
});

it('gagal dengan jelas bila ruang kode habis', function () {
    foreach (range(0, 9) as $digit) {
        Order::factory()->for($this->umkm)->create(['payment_code' => "P-{$digit}"]);
    }

    app(PaymentCodeGenerator::class)->generate($this->umkm->id, today());
})->throws(RuntimeException::class);
