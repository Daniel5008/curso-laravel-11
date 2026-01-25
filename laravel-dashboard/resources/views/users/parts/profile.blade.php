<div class="card">

   <form action="{{ route('users.updateProfile', $user->id) }}" method="post">
      @csrf
      @method('PUT')

      <div class="card-header">
         Perfil</div>

      <div class="card-body">

         <div class="mb-3">
            <label for="name" class="form-label">Register type</label>
            <select class="form-control @error('type') is-invalid @enderror" name="type">
               @foreach (['cpf', 'cnpj'] as $typeOption)
                  <option value="{{ $typeOption }}"
                     @selected(old('type', $user?->profile->type) == $typeOption)>
                     {{ strtoupper($typeOption) }}</option>
               
               @endforeach
            </select>
            @error('type')
               <div class="invalid-feedback">{{ $message }}</div>
            @enderror
         </div>
         <div class="mb-3">
            <label for="address" class="form-label">Address</label>
            <input type="text" class="form-control @error('address') is-invalid @enderror"
               value="{{ old('address') ?? $user?->profile->address }}" name="address" />
            @error('address')
               <div class="invalid-feedback">{{ $message }}</div>
            @enderror
         </div>

      </div>
      <div class="card-footer">
         <button type="submit" class="btn btn-primary">Edit</button>
      </div>

   </form>

</div>