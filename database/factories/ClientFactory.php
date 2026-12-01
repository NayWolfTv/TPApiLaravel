<?php

namespace Database\Factories;
use App\Models\Client;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<Client>
 */
class ClientFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
{
    return [
        'nom' => $this->faker->firstName(),
        'prenom' => $this->faker->lastName(),
        'email' => $this->faker->unique()->safeEmail(),
        'password' => '$2y$12$e5...your_hashed_password...', // ou Hash::make('password')
    ];
}
}
