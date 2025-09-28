<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;

class ProjectPolicy
{
    /**
     * Create a new policy instance.
     */
    public function __construct()
    {
//
    }

    public function CheckProject(User $user , Project $project)
    {
        $tasks_id = Task::get()->pluck(['project_id']);
        return $tasks_id->contains($project->id);
    }
}
