<?php

use App\Enums\OrderStatus;

it('mengizinkan transisi yang sah', function (OrderStatus $from, OrderStatus $to) {
    expect($from->canTransitionTo($to))->toBeTrue();
})->with([
    [OrderStatus::AwaitingConfirmation, OrderStatus::Cooking],
    [OrderStatus::AwaitingConfirmation, OrderStatus::Cancelled],
    [OrderStatus::Cooking, OrderStatus::ReadyForPickup],
    [OrderStatus::Cooking, OrderStatus::Cancelled],
    [OrderStatus::ReadyForPickup, OrderStatus::Completed],
]);

it('menolak semua transisi di luar tabel', function () {
    $valid = [
        'menunggu_konfirmasi' => ['dimasak', 'dibatalkan'],
        'dimasak' => ['siap_diambil', 'dibatalkan'],
        'siap_diambil' => ['selesai'],
        'selesai' => [],
        'dibatalkan' => [],
    ];

    foreach (OrderStatus::cases() as $from) {
        foreach (OrderStatus::cases() as $to) {
            expect($from->canTransitionTo($to))
                ->toBe(in_array($to->value, $valid[$from->value], true), "{$from->value} -> {$to->value}");
        }
    }
});

it('punya label bahasa Indonesia', function () {
    expect(array_map(fn (OrderStatus $status) => $status->label(), OrderStatus::cases()))
        ->toBe(['Menunggu konfirmasi', 'Dimasak', 'Siap diambil', 'Selesai', 'Dibatalkan']);
});
