<?php

namespace App\Http\Controllers;

use App\Enums\TaskStatus;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\TaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Mail\MailTaskAssigned;
use App\Mail\TaskAssingedMail;
use App\Models\Client;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use App\Notifications\TaskAssigned;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Mail;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $tasks = Task::with(['user', 'project'])
            ->paginate(10);
        return view('Task.index', ['tasks' => $tasks]);
    }

    public function create(): View
    {
        $users = User::all()->append('full_name');
        $projects = Project::all();
        $statuses = TaskStatus::cases();

        return view('Task.create', [
            'users' => $users,
            'projects' => $projects,
            'statuses' => $statuses,
        ]);
    }

    public function store(TaskRequest $request)
    {

        $task = Task::create($request->validated());
        $user = User::find($request->user_id);
        $user->notify(new TaskAssigned($task));
        //Mail::to($user)->send(new TaskAssingedMail($task));
        return redirect()->route('tasks.index')->with('status', 'Task created successfully');
    }

    public function show(Task $task): View
    {
      $task->load('user', 'project');

        return view('Task.show', ['task' => $task]);
    }

    public function edit(Task $task): View
    {
        $users = User::all()->append('full_name');
        $projects = Project::all();
        $statuses = TaskStatus::cases();

        return view('Task.edit', [
            'task' => $task,
            'users' => $users,
            'projects' => $projects,
            'statuses' => $statuses,
        ]);
    }

    public function update(TaskRequest $request, Task $task): RedirectResponse
    {
        if ($task->user_id !== $request->user_id) {
            $user = User::find($request->user_id);

            $user->notify(new TaskAssigned($task));
            //Mail::to($user)->send(new TaskAssingedMail($task));
            // to delay the sending
//            Mail::to($request->user())
//                ->cc($moreUsers)
//                ->bcc($evenMoreUsers)
//                ->later(now()->addMinutes(10), new OrderShipped($order));
        }

        $task->update($request->validated());

        return redirect()->route('tasks.index')->with('status', 'Task updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {

        $task->delete();
        return redirect()->route('tasks.index');
//        if(Gate::denies('Checktask',$task)){
//            return 79;
//            $task->delete();
//            return redirect()->route('tasks.index');
//        }
//        return  abort(Response::HTTP_FORBIDDEN, '403 Forbidden , task belongs to Project , Cannot delete.');

    }
}
