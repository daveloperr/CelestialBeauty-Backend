<?php

namespace App\Http\Controllers;

use App\Models\Viewing;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ViewingController extends Controller
{
public function index()
{
    return Viewing::all();
}

// Create
public function store(Request $request)
{
    $request->validate([
        'title' => 'required',
        'description' => 'required',
    ]);

    return Viewing::create($request->all());
}

// List
public function show(Request $viewing)
{
    return $viewing;
}

// Update
public function update(Request $request, Viewing $viewing)
{
    $request->validate([
        'title' => 'required',
        'description' => 'required',
    ]);

    $viewing->update($request->all());
    return $viewing;
}

// Delete
public function destroy(Request $viewing)
{
    $viewing->delete();
    return response()->noContent();
}

}