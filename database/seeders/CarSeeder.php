<?php

namespace Database\Seeders;

use App\Models\Car;
use App\Models\CarBrand;
use App\Models\CarModel;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CarSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Создаём 5 брендов
        CarBrand::factory()->count(5)->create();

        // Для каждого бренда создаём по 8 моделей (5*8=40)
        CarBrand::all()->each(function ($brand) {
            CarModel::factory()->count(8)->for($brand)->create();
        });

        // Создаём 20 автомобилей с рандомными связями бренда и модели
        Car::factory()->count(20)->create();
    }
}
