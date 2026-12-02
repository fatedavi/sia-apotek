<?php

namespace Database\Factories;

use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Tenant>
 */
class TenantFactory extends Factory
{
    protected $model = Tenant::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'code' => fake()->unique()->bothify('TEN-####'),
            'name' => fake()->company().' Apotek',
            'npwp' => fake()->numerify('##.###.###.#-###.###'),
            'is_pkp' => true,
            'vat_rate_pct' => 11,
            'status' => 'active',
            'timezone' => 'Asia/Jakarta',
            'settings' => [],
        ];
    }
}
