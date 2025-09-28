<?php

namespace App\Http\Controllers;

use App\Enums\ProjectStatus;
use App\Http\Requests\ProjectRequest;
use App\Models\Client;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use phpDocumentor\Reflection\Types\String_;

class ApiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
       return 'store';
    }

    /**
     * Display the specified resource.
     */
    public function show(Project $project)
    {
        return $project;
      // return Project::findOrFail($id);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ProjectRequest $request, Project $project)
    {
        return $project;

        if ($project->user_id !== $request->user_id) {
            $user = User::find($request->user_id);

            // $user->notify(new ProjectAssigned($project));
        }
        $project->update($request->validated());
        return redirect()->route('projects.index');
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
