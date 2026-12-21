<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AccessSeeder::class,     // roles, permissions, Super Admin
            ThemeSeeder::class,      // four themes + colour presets
            CatalogSeeder::class,    // countries, destinations, categories
            MediaSeeder::class,      // licensed demo photography → shared media library
            PackageSeeder::class,    // 30 master packages with itineraries
            DemoSeeder::class,       // three sample agencies + sample leads
        ]);
    }
}
