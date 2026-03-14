<?php

namespace Database\Factories\Sales;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Sales\Models\Shipment;

class ShipmentFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Shipment::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'total_qty' => $this->faker->numberBetween(1, 20),
        ];
    }
}
