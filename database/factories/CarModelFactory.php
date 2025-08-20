<?php

namespace Database\Factories;

use App\Models\CarBrand;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\CarModel>
 */
class CarModelFactory extends Factory
{

    public function definition()
    {
        return [
            'name' => $this->faker->word(),
            'car_brand_id' => CarBrand::inRandomOrder()->first()->id ?? CarBrand::factory(),
        ];
    }
}
