<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TermController extends Controller
{
    public function index()
    {
        return view('terms');
    }


     function store(Request $request)
    {
        $request->validate([ 'accept_terms' => ['required', 'boolean']]);
        auth()->user()->update([
            'accept_terms' => now(),
        ]);

        return redirect()->route('home');
    }
}
