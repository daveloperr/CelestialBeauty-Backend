<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TaskController extends Controller
{
public function index()
{
    return Task::all();
}

// Create
public function store(Request $request)
{
    $request->validate([
        'title' => 'required',
        'description' => 'required',
    ]);

    return Task::create($request->all());
}

// List
public function show(Task $task)
{
    return $task;
}

// Update
public function update(Request $request, Task $task)
{
    $request->validate([
        'title' => 'required',
        'description' => 'required',
    ]);

    $task->update($request->all());
    return $task;
}

// Delete
public function destroy(Task $task)
{
    $task->delete();
    return response()->noContent();
}

}