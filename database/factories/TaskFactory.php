<?php

namespace Database\Factories;

use App\Enums\ProjectStatus;
use App\Enums\TaskStatus;
use App\Models\Client;
use App\Models\Project;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Task>
 */
class TaskFactory extends Factory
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
            'deadline'=> Carbon::parse(fake()->dateTimeBetween('now +1 day','+1 month')),
            'user_id'=> User::factory(),
            'project_id'=> Project::factory(),
            'status'=> fake()->randomElement(TaskStatus::cases()),
        ];
    }
}
