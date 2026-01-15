<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    public function index()
    {
        $users = User::paginate(5); //paginacao de 5 em 5

        //1o parametro: nome da view, 2o parametro: array de dados que quero passar para a view
        return view('users/index', [ //pode ser users.index
            'greeting' => 'Olá, usuários!',
            'users' => $users
        ]);
    }

    public function create()
    {
        return view('users/create');
    }

    public function store(Request $request)
    {

        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048'
        ]);

        if (!empty($validatedData['avatar']) && $validatedData['avatar']->isValid()) {
            //logica de upload
            $path = $validatedData['avatar']->store(); //salva o arquivo na pasta storage/app e retorna o caminho
        }

        // // Criação do novo usuário
        // $user = User::create([
        //     'name' => $validatedData['name'],
        //     'email' => $validatedData['email'],
        //     'password' => bcrypt($validatedData['password']),
        // ]);

        // Redirecionamento após a criação bem-sucedida
        return redirect()->back();


    }

    public function show(User $user)
    {
        return view('users/show', [
            'user' => $user
        ]);

    }
}
