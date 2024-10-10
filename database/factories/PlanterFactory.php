<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Planter;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Planter>
 */
class PlanterFactory extends Factory
{
    protected $model = Planter::class;
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            // 'first_name' => $this->faker->firstName,
            // 'last_name' => $this->faker->lastName,
            // 'phoneNum' => $this->faker->phoneNumber,
            // 'address' => $this->faker->address,
            // 'association' => $this->faker->company,
            // 'created_at' => now(),
            // 'updated_at' => now(),
        ];
    }
}
