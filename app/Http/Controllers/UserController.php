<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::all();
        return view('users.index',[
            'users' => $users,
            'title_header' => 'User Management'
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('users.create',[
            'title_header' => 'User Creation'
        ]);
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'user_id' => 'required|string|max:16|regex:/^[a-zA-Z0-9]+$/|unique:users,user_id',
                'username' => 'required|string|max:16',
                'password' => 'required|string|max:16|regex:/^[a-zA-Z0-9]+$/',
            ], [
                'user_id.required' => 'User ID is required.',
                'user_id.max' => 'User ID must not exceed 16 characters.',
                'user_id.regex' => 'User ID must contain only half-width alphanumeric characters.',
                'user_id.unique' => 'This User ID is already taken.',
                'username.required' => 'Username is required.',
                'username.max' => 'Username must not exceed 16 characters.',
                'password.required' => 'Password is required.',
                'password.max' => 'Password must not exceed 16 characters.',
                'password.regex' => 'Password must contain only half-width alphanumeric characters.',
            ]);

            $user = User::create([
                'user_id' => $request->user_id,
                'username' => $request->username,
                'password' => Hash::make($request->password),
            ]);

            return redirect()->route('user.index')
                ->with('success', 'User created successfully!');
        } catch (ValidationException $e) {
            return redirect()->back()
                ->withErrors($e->errors())
                ->withInput();
        }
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
    public function edit(string $id)
    {
          $user = User::findOrFail($id);
           return view('users.edit',[
            'user' => $user,
            'title_header' => 'User Creation'
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
{
   
    $user = User::findOrFail($id);
    if ($request->has('user_id') && $request->user_id !== $user->user_id) {
        return redirect()->back()
            ->withErrors(['user_id' => 'User ID cannot be changed.'])
            ->withInput();
    }

    $request->validate([
        'username' => 'required|string|max:16',
        'password' => 'nullable|string|max:16|regex:/^[a-zA-Z0-9]+$/',
    ], [
        'username.required' => 'Username is required.',
        'username.max' => 'Username must not exceed 16 characters.',
        'password.max' => 'Password must not exceed 16 characters.',
        'password.regex' => 'Password must contain only half-width alphanumeric characters.',
    ]);

    $user->username = $request->username;
    if (!empty($request->password)) {
        $user->password = Hash::make($request->password);
    }

    $user->save();

    return redirect()->route('user.index')->with('success', 'User updated successfully!');
}


    public function destroy($id)
    {
        $user = User::findOrFail($id);

        $user->delete();

        return redirect()->route('user.index')
                        ->with('success', 'User deleted successfully!');
    }
}
