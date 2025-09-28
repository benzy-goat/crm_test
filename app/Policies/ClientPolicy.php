<?php

namespace App\Policies;

use App\Models\Client;
use App\Models\Project;
use App\Models\User;

class ClientPolicy
{
    /**
     * Create a new policy instance.
     */
    public function __construct()
    {

    }
    public function checkClient(User $user , Client $client ){

        $project_ids = Project::get()->pluck(['client_id']);
        return !$project_ids->contains($client->id);
    }
}
