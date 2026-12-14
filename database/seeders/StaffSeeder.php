<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\Umkm;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class StaffSeeder extends Seeder
{
    /**
     * Satu akun owner, kasir, dan dapur per warung. Kata sandi dari SEED_STAFF_PASSWORD;
     * bila kosong dibuat acak dan hanya ditampilkan sekali di konsol.
     */
    public function run(): void
    {
        $password = (string) config('laku.seed_staff_password');
        $generated = $password === '';

        if ($generated) {
            $password = Str::password(16, symbols: false);
        }

        $emails = [];

        foreach (Umkm::orderBy('id')->get() as $umkm) {
            foreach ([Role::Owner, Role::Kasir, Role::Dapur] as $role) {
                $email = "{$role->value}.{$umkm->slug}@example.test";

                User::updateOrCreate(['email' => $email], [
                    'name' => Str::ucfirst($role->value).' '.$umkm->name,
                    'password' => $password,
                    'role' => $role,
                    'umkm_id' => $umkm->id,
                ]);

                $emails[] = $email;
            }
        }

        $this->command?->info('Akun staf contoh:');
        $this->command?->line('  '.implode(PHP_EOL.'  ', $emails));

        if ($generated) {
            $this->command?->warn('SEED_STAFF_PASSWORD kosong. Kata sandi acak untuk semua akun di atas (hanya ditampilkan sekali):');
            $this->command?->line('  '.$password);
        }
    }
}
