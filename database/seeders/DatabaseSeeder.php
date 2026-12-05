<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Car;
use App\Models\CarModel;
use App\Models\Manufacturer;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
{
    User::create([
        'name' => 'Admin',
        'email' => 'admin@example.com',
        'password' => 'password',
    ]);

        $vw = Manufacturer::create(['name' => 'Volkswagen', 'founded_year' => 1937]);
        $bmw = Manufacturer::create(['name' => 'BMW', 'founded_year' => 1916]);
        $toyota = Manufacturer::create(['name' => 'Toyota', 'founded_year' => 1937]);

        $golf = $vw->carModels()->create(['name' => 'Golf']);
        $passat = $vw->carModels()->create(['name' => 'Passat']);
        $x5 = $bmw->carModels()->create(['name' => 'X5']);
        $series3 = $bmw->carModels()->create(['name' => '3 Series']);
        $corolla = $toyota->carModels()->create(['name' => 'Corolla']);

        $golf->cars()->create(['year' => 2018, 'mileage' => 85000]);
        $golf->cars()->create(['year' => 2021, 'mileage' => 32000]);
        $passat->cars()->create(['year' => 2016, 'mileage' => 140000]);
        $x5->cars()->create(['year' => 2020, 'mileage' => 60000]);
        $series3->cars()->create(['year' => 2019, 'mileage' => 75000]);
        $corolla->cars()->create(['year' => 2022, 'mileage' => 15000]);
}
}
