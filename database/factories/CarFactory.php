<?php

namespace Database\Factories;

use App\Models\CarBrand;
use App\Models\CarModel;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Car>
 */
class CarFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // Вытаскиваем случайный бренд и модель для него
        $brand = CarBrand::inRandomOrder()->first() ?? CarBrand::factory()->create();
        $model = CarModel::where('car_brand_id', $brand->id)->inRandomOrder()->first() ?? CarModel::factory()->for($brand)->create();

        return [
            'car_brand_id' => $brand->id,
            'car_model_id' => $model->id,
            'year' => $this->faker->year($max = 'now'),
            'mileage' => $this->faker->numberBetween(0, 200000),
            'color' => $this->faker->safeColorName(),
        ];
    }
}
