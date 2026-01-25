@extends('layouts.default')
@section('pageTitle', 'Edit User')
@section('content')

   @session('status')
      <div class="alert alert-success">
         {{ session('status') }} {{-- ou é possivel utilizar a variavel $value --}}
      </div>
   @endsession

   @include('users.parts.basic-details')
   <br />
   @include('users.parts.profile')
   <br />
   @include('users.parts.interests')
   <br />
   @include('users.parts.roles')

@endsection