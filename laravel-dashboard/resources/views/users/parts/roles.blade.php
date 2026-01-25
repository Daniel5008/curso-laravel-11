<div class="card">

   <form action="{{ route('users.updateRoles', $user->id) }}" method="post">
      @csrf
      @method('PUT')

      <div class="card-header">
         Roles</div>

      <div class="card-body">

         @foreach ($roles as $role)
            <div class="form-check">
               <input class="form-check-input @error('roles') is-invalid @enderror" type="checkbox"
                  value="{{ $role->id }}" name="roles[]"
                  @checked($user->roles->contains($role->id))>
               <label class="form-check-label" for="check{{ $role->name }}">
                  {{ $role->name }}
               </label>
            </div>


            @if ($loop->last)
               @error('roles')
                  <div class="invalid-feedback">{{ $message }}</div>
               @enderror

            @endif
         @endforeach


      </div>
      <div class="card-footer">
         <button type="submit" class="btn btn-primary">Edit</button>
      </div>

   </form>

</div>