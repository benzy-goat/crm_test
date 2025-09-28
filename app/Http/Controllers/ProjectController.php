<?php

namespace App\Http\Controllers;

use App\Enums\ProjectStatus;
use App\Http\Requests\ProjectRequest;
use App\Models\Client;
use App\Models\Project;
use App\Models\User;
use App\Notifications\ProjectAssigned;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $projects =  Project::with(['user','client'])
         //   ->where('status','open')
            ->paginate(8);

        return view('Project.index', ['projects' => $projects]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $users = User::all()->append('full_name');
        $clients = Client::all();
        $statuses = ProjectStatus::cases();

        return view('Project.create', [
            'users' => $users,
            'clients' => $clients,
            'statuses' => $statuses,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ProjectRequest $request)
    {

        $project = Project::create($request->validated());
        $user = User::find($request->user_id);
        $user->notify(new ProjectAssigned($project));
        return redirect()->route('projects.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Project $project)
    {

        $project->load('tasks', 'tasks.user', 'user', 'client');
        return view('Project.show', ['project' => $project]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Project $project)
    {
        $users = User::all();
        $clients = Client::all();
        $statuses = ProjectStatus::cases();

        return view('Project.edit', [
            'project' => $project,
            'users' => $users,
            'clients' => $clients,
            'statuses' => $statuses,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ProjectRequest $request, Project $project)
    {
        $project->update($request->validated());
        $user = User::find($request->user_id);
        $user->notify(new ProjectAssigned($project));
        return redirect()->route('projects.index');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project)
    {
//        if(Gate::allows('CheckProject',$project)){
//
//            return  abort(Response::HTTP_FORBIDDEN, '403 Forbidden , Project belongs to tasks , Cannot delete.');
//
//        }
//        return 66;
        $project->delete();
        return redirect()->route('projects.index');
    }
}
