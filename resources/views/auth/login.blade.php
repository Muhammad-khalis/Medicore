@extends('layouts.auth')
@section('title', 'Sign In')

@section('content')
<div class="form-head">
    <h2>Welcome back</h2>
    <p>Sign in to your MediCore account</p>
</div>

@if($errors->any())
<div class="alert alert-danger">
    <i class="fa-solid fa-circle-exclamation"></i>
    {{ $errors->first() }}
</div>
@endif

<form method="POST" action="{{ route('login') }}">
    @csrf

    <div class="form-group">
        <label class="form-label" for="email">Email Address</label>
        <div class="input-wrap">
            <i class="fa-regular fa-envelope input-icon"></i>
            <input type="email" id="email" name="email"
                   class="form-control @error('email') is-invalid @enderror"
                   value="{{ old('email') }}" required autofocus
                   placeholder="doctor@hospital.com">
        </div>
        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="form-group">
        <label class="form-label" for="password">Password</label>
        <div class="input-wrap">
            <i class="fa-solid fa-lock input-icon"></i>
            <input type="password" id="password" name="password"
                   class="form-control @error('password') is-invalid @enderror"
                   required placeholder="••••••••">
        </div>
        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <label style="display:flex;align-items:center;gap:8px;font-size:.82rem;color:#374151;margin-bottom:16px;cursor:pointer;">
        <input type="checkbox" name="remember" style="width:15px;height:15px;accent-color:#16a094;">
        Keep me signed in
    </label>

    <button type="submit" class="btn-auth">
        <i class="fa-solid fa-right-to-bracket"></i> Sign In
    </button>
</form>

<div class="auth-footer">
    Don't have an account? <a href="{{ route('register') }}">Create one</a>
</div>
@endsection