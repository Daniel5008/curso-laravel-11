@extends('layouts.app') <!-- layout/app -->

@section('title', 'Cadastrar Usuário')

@section('content')

   <h1>Cadastrar Usuário</h1>

   <form action="{{ route('users.store') }}" method="POST" enctype="multipart/form-data">
      @csrf <!-- Token de segurança para evitar CSRF -->

      @if ($errors->any())
         <div style="color: red;">
            <ul>
               @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
               @endforeach
            </ul>
         </div>
      @endif

      <div>
         <label for="name">Nome:</label>
         <input type="text" id="name" name="name" required value="{{ old('name') }}">
      </div>

      <div>
         <label for="email">Email:</label>
         <input type="email" id="email" name="email" required value="{{ old('email') }}">
      </div>

      <div>
         <label for="password">Senha:</label>
         <input type="password" id="password" name="password" required>
      </div>

      <div>
         <label for="avatar">Avatar:</label>
         <input type="file" id="avatar" name="avatar">
      </div>

      <button type="submit">Cadastrar</button>

@endsection
