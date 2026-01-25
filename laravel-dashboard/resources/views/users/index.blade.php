@extends('layouts.default')
@section('page-title', 'Users')
@section('page-actions')
  <a href="{{ route('users.create') }}" class="btn btn-primary">Add User</a>
@endsection

@section('content')

  @session('status')
    <div class="alert alert-success">
      {{ session('status') }} {{-- ou é possivel utilizar a variavel $value --}}
    </div>
  @endsession

  <form action="{{ route('users.index') }}" method="get" class="mt-3">
    <div class="input-group input-group-sm mb-3" style="width: 30%;">
      <input type="text" class="form-control" placeholder="Search users..." name="keyword"
        value="{{ request('keyword') }}">
      <button class="btn btn-primary" type="submit">Search</button>
    </div>
  </form>

  <table class="table">
    <thead>
      <tr>
        <th scope="col">#</th>
        <th scope="col">Name</th>
        <th scope="col">Email</th>
        <th scope="col">Actions</th>
      </tr>
    </thead>
    <tbody>
      @foreach ($users as $user)
        <tr>
          <th scope="row">{{ $user->id }}</th>
          <td>{{ $user->name }}</td>
          <td>{{ $user->email }}</td>
          <td>
            @can('edit', App\Models\User::class)
              <a href="{{ route('users.edit', $user->id) }}" class="btn btn-sm btn-primary">Edit</a>
            @endcan
            @can('destroy', App\Models\User::class)
              <form action="{{ route('users.destroy', $user->id) }}" method="post" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-danger"
                  onclick="return confirm('Are you sure you want to delete this user?')">Delete</button>
              </form>
            @endcan

          </td>
        </tr>
      @endforeach

    </tbody>
  </table>

  {{ $users->links() }}


@endsection