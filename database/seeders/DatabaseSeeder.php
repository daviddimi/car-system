<?php

namespace Database\Seeders;

use App\Models\Manufacturer;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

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

        $golf->cars()->create(['year' => 2018, 'mileage' => 85000, 'image' => $this->carImage('golf-2018')]);
        $golf->cars()->create(['year' => 2021, 'mileage' => 32000, 'image' => $this->carImage('golf-2021')]);
        $passat->cars()->create(['year' => 2016, 'mileage' => 140000, 'image' => $this->carImage('passat-2016')]);
        $x5->cars()->create(['year' => 2020, 'mileage' => 60000, 'image' => $this->carImage('x5-2020')]);
        $series3->cars()->create(['year' => 2019, 'mileage' => 75000, 'image' => $this->carImage('series3-2019')]);
        $corolla->cars()->create(['year' => 2022, 'mileage' => 15000, 'image' => $this->carImage('corolla-2022')]);
    }

    // копира снимката в storage и връща пътя, който се пази в базата
    private function carImage(string $name): ?string
    {
        $path = database_path("seeders/images/{$name}.jpg");

        if (! file_exists($path)) {
            return null;
        }

        Storage::disk('public')->put("cars/{$name}.jpg", file_get_contents($path));

        return "cars/{$name}.jpg";
    }
}
