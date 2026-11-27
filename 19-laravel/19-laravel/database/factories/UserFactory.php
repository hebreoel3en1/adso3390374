<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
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
        static $malePhotoIndex = 3;
        static $femalePhotoIndex = 1;

        $gender = fake()->randomElement(['male', 'female']);
        $firstName = fake()->firstName($gender);
        $lastName = fake()->lastName();
        $fullname = "{$firstName} {$lastName}";

        $emailPrefix = Str::slug($firstName . $lastName, '');
        $email = $emailPrefix . fake()->unique()->numberBetween(100000, 999999) . '@gmail.com';

        if ($gender === 'male') {
            $photoNumber = (($malePhotoIndex - 1) % 25) + 1;
            $malePhotoIndex++;
        } else {
            $photoNumber = (($femalePhotoIndex - 1) % 25) + 1;
            $femalePhotoIndex++;
        }

        return [
            'document' => (int) fake()->unique()->numerify('10########'),
            'fullname' => $fullname,
            'gender' => $gender,
            'birthdate' => fake()->dateTimeBetween('-55 years', '-18 years')->format('Y-m-d'),
            'photo' => "{$gender}-{$photoNumber}.jpg",
            'phone' => fake()->unique()->numerify('320#######'),
            'email' => $email,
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
}
