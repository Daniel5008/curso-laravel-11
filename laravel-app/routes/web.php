<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Models\Post;

Route::get('/', function () {
    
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
    $post = Post::where('title', 'LIKE', '%primeiro%')->get(); // 1o parametro: coluna, 2o parametro: operador, 3o parametro: valor
    dd($post);



    // return view('welcome');
});



Route::get('/admin/usuarios', [UserController::class, 'index']); // 1 parametro: nome do controller, 2 parametro: nome do metodo (definido no escopo do controller)

Route::get('/admin/usuarios/{user}', [UserController::class, 'show']); // Rota com parametro dinâmico {id}