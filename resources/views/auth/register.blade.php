@extends('layouts.app')

@section('content')
<h3>Register</h3>

<form method="POST" action="{{ route('register') }}">
    @csrf

    <div class="mb-2">
        <label>Full Name</label>
        <input type="text" name="name" class="form-control" value="{{ old('name') }}">
        @error('name') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="mb-2">
        <label>Email</label>
        <input type="email" name="email" class="form-control">
        @error('email') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="mb-2">
        <label>Password</label>
        <input type="password" name="password" class="form-control">
        @error('password') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="mb-2">
        <label>Confirm Password</label>
        <input type="password" name="password_confirmation" class="form-control">
    </div>

    <button class="btn btn-primary mt-2">Register</button>
    <a href="{{ route('login.form') }}">Already have account?</a>
</form>
@endsection
