<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Customer>
 */
class CustomerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    //This method defines the default state for the Customer model.
    //It uses the Faker library to generate realistic fake data for various fields of the Customer model.
    //The generated data includes the customer's name, type (individual or business), email, address, city, state, and postal code.
    //The generated data is returned as an associative array, where the keys correspond to the model's attributes.
    {
        $type = $this ->faker ->randomElement(['I', 'B']);
        $name = $type === 'I' ? $this->faker->name() : $this->faker->company();
 

        return [
            'name' => $name,
            'type' => $type,
            'email' => $this->faker->email(),
            'address' => $this->faker->address(),
            'city' => $this->faker->city(),
            'state' => $this->faker->state(),
            'postal_code' => $this->faker->postcode()
        ];
    }
}
