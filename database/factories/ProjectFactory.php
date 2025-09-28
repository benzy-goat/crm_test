<?php

namespace Database\Factories;

use App\Enums\ProjectStatus;
use App\Models\Client;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Project>
 */
class ProjectFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title'=> fake()->sentence(),
            'description'=> fake()->paragraph(),
            'begin'=> Carbon::parse(fake()->dateTimeBetween('now +1 day','+1 week')),
            'deadline'=> Carbon::parse(fake()->dateTimeBetween('now +1 day','+1 month')),
            'user_id'=> User::factory(),
            'client_id'=> Client::factory(),
            'status'=> fake()->randomElement(ProjectStatus::cases()),
        ];
    }
}
