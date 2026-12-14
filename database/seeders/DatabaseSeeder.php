<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Foto di disk "public" baru bisa diakses browser lewat tautan public/storage.
        if (! app()->runningUnitTests() && ! file_exists(public_path('storage'))) {
            Artisan::call('storage:link');
        }

        $this->call([
            UmkmSeeder::class,
            MenuSeeder::class,
            StaffSeeder::class,
        ]);
    }
}
