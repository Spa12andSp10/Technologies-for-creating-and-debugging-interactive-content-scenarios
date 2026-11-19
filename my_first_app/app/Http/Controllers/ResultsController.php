<?php

namespace App\Http\Controllers;

use App\Models\Client;

class ResultsController extends Controller
{
    public function create()
    {
        $forms = Client::latest('id')->get();

        return view('results', compact('forms'));
    }
}