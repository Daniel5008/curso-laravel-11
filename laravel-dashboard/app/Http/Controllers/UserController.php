<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {

        $users = User::all();

        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        $input = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
        ]);

        User::create($input);

        return redirect()
            ->route('users.index')
            ->with('status', 'User created successfully.');
    }

    public function edit(User $user)
    {
        $user->load('profile', 'interests');
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $input = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'exclude_if:password,null|string|min:8',
        ]);

        $user->fill($input);
        $user->save();

        return redirect() 
            ->route('users.index')
            ->with('status', 'User updated successfully.');
    }

    public function updateProfile(Request $request, User $user)
    {
        $input = $request->validate([
            'type' => 'required|string|in:cpf,cnpj',
            'address' => 'nullable|string|max:255',
        ]);

        UserProfile::updateOrCreate( //first parameter is the condition to find the record, second is the data to update/create
            ['user_id' => $user->id],
            $input
        );

        return back()
            ->with('status', 'Profile updated successfully.');
    }

    public function updateInterests(Request $request, User $user)
    {
        $input = $request->validate([
            'interests' => 'nullable|array',
        ]);

        $user->interests()->delete(); // Remove existing interests

        if(!empty($input['interests'])) {
            $user->interests()->createMany($input['interests']);
        }

        return back()
            ->with('status', 'Interests updated successfully.');
    }

    public function destroy(User $user)
    {
        $user->delete();

        return back()
            ->with('status', 'User deleted successfully.');
    }
}


