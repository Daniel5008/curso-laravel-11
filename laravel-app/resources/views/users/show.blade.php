@extends('layouts.app')

@section('title', 'Mostrando Usuário: ' . $user->name)

@section('content')

   <h1>Mostrando Usuário: {{ $user->name }}</h1>

   @if ($user->id == 1)
      <p>Este usuário é administrador.</p>
   @else
      <p>Este usuário não é administrador.</p>
   @endif

@endsection