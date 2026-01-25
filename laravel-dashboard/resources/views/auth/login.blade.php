@extends('layouts.auth')
@section('body-class', 'login-page')
@section('title', 'Login Page')
@section('content')
   <!doctype html>
   <html lang="en">

   <head>
      <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
      <title>AdminLTE 4 | Login Page</title>

      <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
      <meta name="color-scheme" content="light dark" />
      <meta name="theme-color" content="#007bff" media="(prefers-color-scheme: light)" />
      <meta name="theme-color" content="#1a1a1a" media="(prefers-color-scheme: dark)" />

      <meta name="title" content="AdminLTE 4 | Login Page" />
      <meta name="author" content="ColorlibHQ" />
      <meta name="description"
         content="AdminLTE is a Free Bootstrap 5 Admin Dashboard, 30 example pages using Vanilla JS. Fully accessible with WCAG 2.1 AA compliance." />
      <meta name="keywords"
         content="bootstrap 5, bootstrap, bootstrap 5 admin dashboard, bootstrap 5 dashboard, bootstrap 5 charts, bootstrap 5 calendar, bootstrap 5 datepicker, bootstrap 5 tables, bootstrap 5 datatable, vanilla js datatable, colorlibhq, colorlibhq dashboard, colorlibhq admin dashboard, accessible admin panel, WCAG compliant" />

      <meta name="supported-color-schemes" content="light dark" />
   </head>

   <body class="login-page bg-body-secondary">
      <div class="login-box">
         <div class="login-logo">
            <a href="{{ route('login') }}"><b>Admin</b>LTE</a>
         </div>
         <div class="card">
            <div class="card-body login-card-body">
               <p class="login-box-msg">Sign in to start your session</p>

               @session('status')
                  <div class="alert alert-success">
                     {{ session('status') }} {{-- ou é possivel utilizar a variavel $value --}}
                  </div>
               @endsession

               <form action="{{ route('login') }}" method="post">
                  @csrf
                  <div class="input-group mb-3">
                     <div class="input-group-text">
                        <span class="bi bi-envelope"></span>
                     </div>
                     <input type="email" name="email" class="form-control @error('email') is-invalid
                     @enderror" placeholder="Email" value="{{ old('email') }}" />
                     @error('email')
                        <div class="invalid-feedback">
                           {{ $message }}
                        </div>
                     @enderror
                  </div>
                  <div class="input-group mb-3">
                     <div class="input-group-text">
                        <span class="bi bi-lock-fill"></span>
                     </div>
                     <input type="password" name="password" class="form-control @error('password') is-invalid
                     @enderror" placeholder="Password" />
                     @error('password')
                        <div class="invalid-feedback">
                           {{ $message }}
                        </div>
                     @enderror
                  </div>
                  <div class="row">
                     <div class="col-12">
                        <div class="d-grid gap-2">
                           <button type="submit" class="btn btn-primary">Login</button>
                        </div>
                     </div>
                  </div>
               </form>
               <div class="mt-2 text-center">
                  <p class="mb-1">
                     <a href="{{ route('password.request') }}">I forgot my password</a>
                  </p>
                  <p class="mb-0">
                     <a href="{{ route('register') }}" class="text-center"> Register a new membership </a>
                  </p>
               </div>
            </div>
         </div>
      </div>

   </body>

   </html>

@endsection