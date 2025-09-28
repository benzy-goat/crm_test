<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $withDeleted = null;
        if (request('delete') === 'true'){
              $withDeleted = true;
        }

        $users = User::query()->when($withDeleted,function ($q){
            return $q->onlyTrashed();
        })->with('roles')->paginate(10);

        return view('User.index',[
            'users'=>$users,
            'withDeleted'=>$withDeleted
        ]);

    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

        $roles = Role::all();
        return view('User.create',['roles'=>$roles]);

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user = User::create([
            'name'=>$request->name,
            'firstName'=>$request->name,
            'lastName'=>$request->lastName,
            'email'=>$request->email,
            'phone'=>$request->phone,
            'password'=>$request->password,
            'address'=>$request->address,
        ]);
        if($request->has('accept_terms')){
             $user->accept_terms = Carbon::parse(now());
             $user->save();
        }

        if ($request->has('role')){
            $user->syncRoles($request->role);
        }
        return redirect()->route('users.index')->with('status', __('User created successfully'));

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        $roles = Role::all();
        return view('User.edit', [
            'user' => $user,
            'roles' => $roles
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request , User $user)
    {

        $user -> update([
            'name'=>$request->name,
            'firstName'=>$request->name,
            'lastName'=>$request->lastName,
            'email'=>$request->email,
            'phone'=>$request->phone,
            'address'=>$request->address,
        ]);
        if($request->has('accept_terms')){
            $user->accept_terms = Carbon::parse(now());
            $user->save();
        }
        else{
            $user->accept_terms = null;
            $user->save();
        }

        if ($request->has('role')){
            $user->syncRoles($request->role);
        }
        return redirect()->route('users.index')->with('status', __('User created successfully'));

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        $user->delete();

        return redirect()->route('users.index')->with('status', __('User deleted successfully'));
    }



    public function login(Request $request){

        $attributes = $request->validate([
            'email' =>['required','email'],
            'password' =>['required'],
        ]);

        if(!Auth::attempt($attributes)){
            return back()->withErrors([
                'email'=>' there is  a wrong ..'
            ]);
        }
        $user = User::where('email', $request->email)->first();

        $data['token'] = $user->createToken($request->email)->plainTextToken;
        $data['user'] = $attributes;

        $response = [
            'message' => 'user is logged in successfully.',
            'data' => $data,
            'status' => true
        ];

        return response()->json($response);
    }

}
