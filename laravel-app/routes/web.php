<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Models\Post;
use App\Models\User;
use App\Models\Role;

Route::get('/', function () {


    /* CRUD */
    
    //CREATE
    // $post = new Post();
    // $post->title = 'Meu primeiro post';
    // $post->content = 'Conteúdo do meu primeiro post';
    // $post->save(); //persiste no banco de dados

    // $post = Post::create([
    //     'title' => 'Meu segundo post',
    //     'content' => 'Conteúdo do meu segundo post',
    // ]);

    //PARA MAIS EXEMPLOS ESTUDAR ELOQUENT ORM NO LARAVEL DOCS
    // $post = Post::find(1);
    // $post = Post::where('title', 'Meu segundo post')->first();
    // $post = Post::where('title', 'LIKE', '%primeiro%')->get(); // 1o parametro: coluna, 2o parametro: operador, 3o parametro: valor

    //UPDATE
    // $post = Post::find(1); 
    // $post->title = 'Título atualizado do meu primeiro post';
    // $post->save();

    // $input = [
    //     'title' => 'Título atualizado do meu segundo post',
    //     'content' => 'Conteúdo atualizado do meu segundo post',
    // ];
    // $post = Post::find(1);
    // $post->fill($input);
    // $post->save();

    //DELETE
    // $post = Post::find(1);
    // $post->delete();

    //RELACIONAMENTOS

    // One to One
    // $user = User::with('profile')->find(1); //Eager Loading - carrega o relacionamento profile junto com o user

    // $user = User::find(2);
    // $user->profile()->create([ //acessa o relacionamento definido no model User
    //     'type' => 'PF',
    //     'document_number' => '12345678912',
    // ]);
    // dd($user->profile->document_number);


    // One to Many

    // $user = User::with('posts')->find(1);
    // $user = User::with('posts', 'profile')->find(1);
    //CREATE
    // $user->posts()->create([
    //     'title' => 'Post 4 do usuário 1',
    //     'content' => 'Conteúdo do post 4 do usuário 1',
    // ]);

    //UPDATE
    // $user->posts()->first()->fill([
    //     'title' => 'Título atualizado do post 1 do usuário 1',
    // ])->save();

    //DELETE
    // $user->posts()->latest()->first()->delete();


    // Many to Many

    // $user = User::with('roles')->find(1);
    //CREATE
    // $user->roles()->attach(1); //associa os roles de id 1 ao user de id 1
    // $user->roles()->attach([1, 2]); //associa os roles de id 1 e 2 ao user de id 1
    // $user->roles()->sync([2, 3]); //sincroniza os roles do user de id 1, removendo os que não estão na lista e adicionando os que não estão associados

    //DELETE
    // $user->roles()->detach(1); //desassocia os roles de id 1 ao user de id 1

    return view('welcome');
});



Route::get('/admin/usuarios', 
    [UserController::class, 
    'index'])->name('users.index'); // 1 parametro: nome do controller, 2 parametro: nome do metodo (definido no escopo do controller)

Route::get('/admin/usuarios/cadastrar',
    [UserController::class, 
    'create'])->name('users.create'); // Rota para exibir o formulário de criação de usuário

Route::post('/admin/usuarios/cadastrar', 
    [UserController::class, 
    'store'])->name('users.store'); // Rota para processar o formulário de criação de usuário

Route::get('/admin/usuarios/{user}', 
    [UserController::class, 
    'show']); // Rota com parametro dinâmico {id}