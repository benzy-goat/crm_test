<?php

namespace App\Http\Controllers;

use App\Http\Requests\ClientRequest;
use App\Http\Resources\ClientResource;
use App\Mail\TaskAssingedMail;
use App\Models\Client;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;

class ClientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       $clients = Client::paginate(10);
       return view('Client.index',['clients'=>$clients]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('Client.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ClientRequest $request)
    {
       Client::create($request->validated());
       return redirect()->route('clients.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Client $client)
    {
        return new  ClientResource($client);
       // return ClientResource::collection(Client::all());
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Client $client)
    {
       return view('Client.edit',['client'=>$client]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ClientRequest $request, Client $client)
    {

       $client -> update([
           'contact_name'=>$request->contact_name,
           'contact_email'=>$request->contact_email,
           'contact_phone'=>$request->contact_phone,
           'company_name'=>$request->company_name,
           'company_address'=>$request->company_address,
           'company_city'=>$request->company_city,
       ]);
       // $client->update([$request->validated()]);
       return redirect()->route('clients.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Client $client)
    {
        if(Gate::allows('checkClient',$client)){

                $client->delete();
                return redirect()->route('clients.index')->with('status', 'Client deleted successfully');
        }
        else{
            return  abort(Response::HTTP_FORBIDDEN, '403 Forbidden , Client belongs to project , Cannot delete.');
        }

    }
}
