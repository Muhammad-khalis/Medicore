@extends('layouts.auth')
@section('title', 'Create Account')

@section('content')
<div class="form-head">
    <h2>Create account</h2>
    <p>Join MediCore Hospital Management System</p>
</div>

<form method="POST" action="{{ route('register') }}">
    @csrf

    <div class="form-group">
        <label class="form-label" for="name">Full Name</label>
        <div class="input-wrap">
            <i class="fa-solid fa-user input-icon"></i>
            <input type="text" id="name" name="name"
                   class="form-control @error('name') is-invalid @enderror"
                   value="{{ old('name') }}" required placeholder="Dr. John Smith">
        </div>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="form-group">
        <label class="form-label" for="email">Email Address</label>
        <div class="input-wrap">
            <i class="fa-regular fa-envelope input-icon"></i>
            <input type="email" id="email" name="email"
                   class="form-control @error('email') is-invalid @enderror"
                   value="{{ old('email') }}" required placeholder="you@hospital.com">
        </div>
        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="form-group">
        <label class="form-label" for="role">Role</label>
        <div class="input-wrap">
            <i class="fa-solid fa-id-badge input-icon"></i>
            <select id="role" name="role" class="form-control" style="padding-left:38px;">
                <option value="admin">Admin</option>
                <option value="doctor">Doctor</option>
                <option value="receptionist">Receptionist</option>
                <option value="nurse">Nurse</option>
            </select>
        </div>
    </div>

    <div class="form-group">
        <label class="form-label" for="password">Password</label>
        <div class="input-wrap">
            <i class="fa-solid fa-lock input-icon"></i>
            <input type="password" id="password" name="password"
                   class="form-control @error('password') is-invalid @enderror"
                   required placeholder="Min. 8 characters">
        </div>
        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="form-group">
        <label class="form-label" for="password_confirmation">Confirm Password</label>
        <div class="input-wrap">
            <i class="fa-solid fa-lock input-icon"></i>
            <input type="password" id="password_confirmation" name="password_confirmation"
                   class="form-control" required placeholder="Repeat password">
        </div>
    </div>

    <button type="submit" class="btn-auth">Create Account</button>
</form>

<div class="auth-footer">
    Already have an account? <a href="{{ route('login') }}">Sign in</a>
</div>
@endsection