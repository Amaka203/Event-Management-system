@extends('layouts.admin')
@section('content')
    

  
 <div>
    <img src="{{ auth()->user()->profileImageUrl() }}" alt="">
 </div>
 

<form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PATCH')

    <div>
        <label for="name">Name *</label>
        <input type="text" name="name" id="name" value="{{ old('name', auth()->user()->name) }}">
        @error('name')
            <span class="text-red-700">{{ $message }}</span>
        @enderror
    </div>

    <div>
        <label for="email">Email *</label>
        <input type="email" name="email" id="email" value="{{ old('email', auth()->user()->email) }}">
        @error('email')
           <span class="text-red-700">{{ $message }}</span>
        @enderror
    </div>

    <div>
        <label for="phone">Phone</label>
        <input type="text" name="phone" id="phone" value="{{ old('phone', auth()->user()->profile?->phone) }}">
        @error('phone')
            <span class="text-red-700">{{ $message }}</span>
        @enderror
    </div>

    <div>ress">Address</label>
        <input type="text" name="address" id="address" value="{{ old('address', auth()->user()->profile?->address) }}">
        @error('address')
            <span class="text-red-700">{{ $message }}</span>
        @enderror
    </div>

    <div>
        <label for="image">Profile Image</label>
        <input type="file" name="image" id="image" accept="image/*">
        @error('image')
      <span class="text-red-700">{{ $message }}</span>
        @enderror
    </div>

    <div>
        <button type="submit">Update Profile</button>
    </div>
</form>


<div>
    <form action="{{ route('admin.profile.password') }}" method="POST">
        @csrf
        @method('PATCH')

    <div>
        <label for="">Current  Password</label>
        <input type="password" name="current_password" >
        @error('current_password')
            <span class="text-red-700">{{ $message }}</span>
            
        @enderror
    </div>

    <div>
        <label for="">New  Password</label>
        <input type="password" name="new_password">
        @error('new_password')
           <span class="text-red-700">{{ $message }}</span>
        @enderror
    </div>

    <div>
        <label for="">Password Confirmation</label>
        <input type="password" name="new_password_confirmation">
        @error('new_password_confirmation')
            <span class="text-red-700">{{ $message }}</span> 
        @enderror
    </div>
    <div>
        <button type="submit">Change Password</button>
</div>
    </form>
</div>


@endsection