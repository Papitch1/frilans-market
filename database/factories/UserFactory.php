<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
            'user_type' => fake()->randomElement(['client', 'freelancer']),
            'phone' => fake()->phoneNumber(),
            'avatar' => null,
            'rating' => fake()->randomFloat(2, 3, 5),
            'reviews_count' => fake()->numberBetween(0, 100),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    /**
     * State for freelancers
     */
    public function freelancer(): static
    {
        return $this->state(fn (array $attributes) => [
            'user_type' => 'freelancer',
            'rating' => fake()->randomFloat(2, 4, 5),
            'reviews_count' => fake()->numberBetween(5, 100),
        ]);
    }

    /**
     * State for clients
     */
    public function client(): static
    {
        return $this->state(fn (array $attributes) => [
            'user_type' => 'client',
            'phone' => fake()->phoneNumber(),
        ]);
    }

    /**
     * State for admin
     */
    public function admin(): static
    {
        return $this->state(fn (array $attributes) => [
            'user_type' => 'admin',
        ]);
    }
}
