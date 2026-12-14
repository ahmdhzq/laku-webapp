<?php

namespace Database\Factories;

use App\Enums\Role;
use App\Models\Umkm;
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
        return [
            'name' => 'Staf Contoh '.fake()->unique()->numberBetween(1, 99999),
            'email' => 'staf'.fake()->unique()->numberBetween(1, 999999).'@example.test',
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make(Str::random(32)),
            'remember_token' => Str::random(10),
            'role' => Role::Kasir,
            'umkm_id' => null,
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

    public function admin(): static
    {
        return $this->state(['role' => Role::Admin, 'umkm_id' => null]);
    }

    public function owner(?Umkm $umkm = null): static
    {
        return $this->staff(Role::Owner, $umkm);
    }

    public function kasir(?Umkm $umkm = null): static
    {
        return $this->staff(Role::Kasir, $umkm);
    }

    public function dapur(?Umkm $umkm = null): static
    {
        return $this->staff(Role::Dapur, $umkm);
    }

    private function staff(Role $role, ?Umkm $umkm): static
    {
        return $this->state(fn () => ['role' => $role, 'umkm_id' => $umkm?->id ?? Umkm::factory()]);
    }
}
