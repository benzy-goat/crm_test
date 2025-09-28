<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;

class TaskPolicy
{
    /**
     * Create a new policy instance.
     */
    public function __construct()
    {
        //
    }
    public function Checktask(User $user , Task $task)
    {
        $projects_id = Project::get()->pluck(['id']);
        return $projects_id->contains($task->project_id);
    }
}
