<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;

class FormController extends Controller
{
    public function create()
    {
        return view('form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:150'],
            'consent' => ['accepted'],
        ]);

        Client::create([
            'name' => $validated['name'],
            'city' => $validated['city'],
            'consent' => $request->boolean('consent'),
        ]);

        return redirect('form/success');
    }
}