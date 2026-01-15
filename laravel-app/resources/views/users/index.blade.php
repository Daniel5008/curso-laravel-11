@extends('layouts.app') <!-- layout/app -->

@section('title', 'Lista de Usuários') {{-- nesse caso não precisa do @endsection --}}

@section('content')

   <h1 class="title">{{ $greeting }}</h1>

   <img src="{{ Vite::asset('resources/images/teste.png') }}" alt="Imagem de teste" />

   <ul>
      @foreach ($users as $user)
         <li class="user-name">{{ $user['name'] }} - {{ $user['email'] }}</li>
      @endforeach
   </ul>

   {{ $users->links() }} <!-- links de paginacao -->

@endsection
