<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    public function index()
    {
        $users = User::all();

        //1o parametro: nome da view, 2o parametro: array de dados que quero passar para a view
        return view('users/index', [ //pode ser users.index
            'greeting' => 'Olá, usuários!',
            'users' => $users
        ]);
    }
    public function show(User $user)
    {
        return view('users/show', [
            'user' => $user
        ]);

    }
}
