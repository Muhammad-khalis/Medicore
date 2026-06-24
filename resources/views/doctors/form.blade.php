@extends('layouts.app')
@section('title', isset($doctor) ? 'Edit Doctor' : 'Add Doctor')
@section('topbar-title', isset($doctor) ? 'Edit Doctor' : 'Add Doctor')

@section('content')
<div class="page-header">
    <div>
        <h1>{{ isset($doctor) ? 'Edit Doctor' : 'Add New Doctor' }}</h1>
        <p>{{ isset($doctor) ? 'Update doctor profile.' : 'Register a new doctor.' }}</p>
    </div>
    <a href="{{ route('doctors.index') }}" class="btn btn-outline"><i class="fa-solid fa-arrow-left"></i> Back</a>
</div>

<div style="max-width:700px;">
    <form method="POST" action="{{ isset($doctor) ? route('doctors.update', $doctor) : route('doctors.store') }}">
        @csrf
        @if(isset($doctor)) @method('PUT') @endif

        <div class="card">
            <div class="card-header"><span class="card-title">Doctor Information</span></div>
            <div class="card-body">
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Full Name <span style="color:#e53935;">*</span></label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name', $doctor->name ?? '') }}" required placeholder="Dr. Full Name">
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email <span style="color:#e53935;">*</span></label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email', $doctor->email ?? '') }}" required placeholder="doctor@hospital.com">
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Phone <span style="color:#e53935;">*</span></label>
                        <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror"
                               value="{{ old('phone', $doctor->phone ?? '') }}" required placeholder="0300-0000000">
                        @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Specialization <span style="color:#e53935;">*</span></label>
                        <select name="specialization" class="form-control @error('specialization') is-invalid @enderror" required>
                            <option value="">Select specialization</option>
                            @foreach(['Cardiology','Dermatology','Endocrinology','Gastroenterology','General Medicine','Gynecology','Neurology','Oncology','Ophthalmology','Orthopedics','Pediatrics','Psychiatry','Radiology','Surgery','Urology'] as $spec)
                                <option value="{{ $spec }}" {{ old('specialization', $doctor->specialization ?? '')==$spec?'selected':'' }}>{{ $spec }}</option>
                            @endforeach
                        </select>
                        @error('specialization')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Qualification</label>
                        <input type="text" name="qualification" class="form-control"
                               value="{{ old('qualification', $doctor->qualification ?? '') }}" placeholder="MBBS, FCPS...">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Experience (Years)</label>
                        <input type="number" name="experience_years" class="form-control" min="0" max="60"
                               value="{{ old('experience_years', $doctor->experience_years ?? 0) }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Status <span style="color:#e53935;">*</span></label>
                        <select name="status" class="form-control" required>
                            <option value="active"   {{ old('status', $doctor->status ?? 'active')=='active'?'selected':'' }}>Active</option>
                            <option value="inactive" {{ old('status', $doctor->status ?? '')=='inactive'?'selected':'' }}>Inactive</option>
                        </select>
                    </div>
                </div>
                <div style="display:flex;gap:12px;justify-content:flex-end;margin-top:8px;">
                    <a href="{{ route('doctors.index') }}" class="btn btn-outline">Cancel</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-floppy-disk"></i>
                        {{ isset($doctor) ? 'Save Changes' : 'Add Doctor' }}
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection