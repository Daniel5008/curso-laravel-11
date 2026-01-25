<div class="card">

   <form action="{{ route('users.update', $user->id) }}" method="post">
      @csrf
      @method('PUT')

      <div class="card-header">
         Basic Details</div>

      <div class="card-body">

         <div class="mb-3">
            <label for="name" class="form-label">Name</label>
            <input type="text" class="form-control @error('name') is-invalid @enderror"
               value="{{ old('name') ?? $user->name }}" name="name" />
            @error('name')
               <div class="invalid-feedback">{{ $message }}</div>
            @enderror
         </div>
         <div class="mb-3">
            <label for="email" class="form-label">Email address</label>
            <input type="email" class="form-control @error('email') is-invalid @enderror"
               value="{{ old('email') ?? $user->email }}" name="email" />
            @error('email')
               <div class="invalid-feedback">{{ $message }}</div>
            @enderror
         </div>

         <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" class="form-control @error('password') is-invalid @enderror" name="password" />
            @error('password') <div class="invalid-feedback">{{ $message }}</div>
            @enderror
         </div>

      </div>
      <div class="card-footer">
         <button type="submit" class="btn btn-primary">Edit</button>
      </div>

   </form>

</div>