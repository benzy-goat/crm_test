<?php

namespace App\Http\Controllers;

use App\Mail\TaskAssingedMail;
use App\Models\Client;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TempController extends Controller
{

    public function dash()
    {
        $users = User::all()->count();
        $projects = Project::all()->count();
        $tasks = Task::all()->count();
        $clients = Client::all()->count();
        return view('dash',[
            'users' => $users,
            'tasks' => $tasks,
            'projects' => $projects,
            'clients' => $clients,
        ]);
    }
    // test on scopes
    public function test_scope(){
        return Task::Test()->get();
    }

    // test for mutators // no need to test the route , because the mutator تطبق على الداتا بيز فوؤا عند تخزين فيها
    public function test_mutators(){
        $user = User::find(2);
        $user->lastName = 'benzo';
        $user->save();
        return $user;
    }

    // test on accessor
    public function test_accessor(){
        $user = User::find(2);
        return $user->firstName;
    }


    // test on initials
    public function test_initials(){
        $user = Auth::user();
        return $user->initials();
    }

    // display a mail in browser
    public function test_mailable(){
        $invoice = Task::find(1);
        return new TaskAssingedMail($invoice);
    }
}
