<?php

namespace Database\Factories\Sales;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Sales\Models\OrderPayment;

class OrderPaymentFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = OrderPayment::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'method' => 'cashondelivery',
        ];
    }
}
