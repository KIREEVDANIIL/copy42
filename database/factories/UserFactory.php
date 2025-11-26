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
            'surname' => fake()->lastName(), // добавлено
            'name' => fake()->firstName(),
            'login' => fake()->unique()->userName(), // добавьте если есть поле login
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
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
     * Состояние для администратора
     */
    public function admin(): static
    {
        return $this->state(fn (array $attributes) => [
            'surname' => 'Admin',
            'name' => 'Administrator',
            'login' => 'admin',
            'email' => 'admin@copymaster.ru',
            'password' => Hash::make('admin'),
        ]);
    }

    /**
     * Состояние для тестового пользователя
     */
    public function testUser(): static
    {
        return $this->state(fn (array $attributes) => [
            'surname' => 'Test',
            'name' => 'User',
            'login' => 'testuser',
            'email' => 'test@example.com',
            'password' => Hash::make('password'),
        ]);
    }
}