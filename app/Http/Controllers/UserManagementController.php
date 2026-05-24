<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\users;


class UserManagementController extends Controller
{
    // Get all users
    public function index()
    {
         return users::all();
         
    }


    // Create a new user
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'username' => 'required',
            'contactEmail' => 'required|string|email|max:255|unique:users',
            'password' => '',
            'role_id' =>'',
            'full_name_raw' => 'required',
        ]);


        $users = users::create([
            'username' => $validatedData['username'],
            'contactEmail' => $validatedData['contactEmail'],
            'password' => bcrypt($validatedData['password']),
            'full_name_raw' => $validatedData['full_name_raw'],
            'role_id' => $validatedData['role_id']
        ]);


        return response()->json($users, 201);
    }


    // Show a specific user
    public function show($user_id)
    {
        $users = users::find($user_id);


        if (!$users) {
            return response()->json(['message' => 'User not found'], 404);
        }


        return response()->json($users);
    }


    public function update(Request $request, $id)
    {
        $users = users::find($id);
       
        if (!$users) {
            return response()->json(['message' => 'User not found'], 404);
        }
   
        // Validate and update the user
        $users->update($request->only([
            'username',
            'contactEmail',
            'role_id',
            'full_name_raw',
        ]));
   
        return response()->json($users, 200);
    }
   


     


// Delete a user
public function destroy($id)
{
    $users = users::find($id);
    $users->delete();
    return response()->json($users, 200);
}




}



