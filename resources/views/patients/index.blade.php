@extends('layouts.app')
@section('title', isset($patient) ? 'Edit Patient' : 'Add Patient')
@section('topbar-title', isset($patient) ? 'Edit Patient' : 'Add Patient')

@section('content')
<div class="page-header">
    <div>
        <h1>{{ isset($patient) ? 'Edit Patient' : 'Add New Patient' }}</h1>
        <p>{{ isset($patient) ? 'Update patient information.' : 'Fill in the form to register a new patient.' }}</p>
    </div>
    <a href="{{ route('patients.index') }}" class="btn btn-outline"><i class="fa-solid fa-arrow-left"></i> Back</a>
</div>

<form method="POST" action="{{ isset($patient) ? route('patients.update', $patient) : route('patients.store') }}">
    @csrf
    @if(isset($patient)) @method('PUT') @endif

    <div class="card" style="margin-bottom:18px;">
        <div class="card-header"><span class="card-title">Personal Information</span></div>
        <div class="card-body">
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Full Name <span style="color:#e53935;">*</span></label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name', $patient->name ?? '') }}" required placeholder="Patient full name">
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email', $patient->email ?? '') }}" placeholder="patient@email.com">
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Phone <span style="color:#e53935;">*</span></label>
                    <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror"
                           value="{{ old('phone', $patient->phone ?? '') }}" required placeholder="0300-0000000">
                    @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Date of Birth <span style="color:#e53935;">*</span></label>
                    <input type="date" name="date_of_birth" class="form-control @error('date_of_birth') is-invalid @enderror"
                           value="{{ old('date_of_birth', isset($patient) ? $patient->date_of_birth : '') }}" required>
                    @error('date_of_birth')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Gender <span style="color:#e53935;">*</span></label>
                    <select name="gender" class="form-control @error('gender') is-invalid @enderror" required>
                        <option value="">Select gender</option>
                        <option value="male"   {{ old('gender', $patient->gender ?? '')=='male'?'selected':'' }}>Male</option>
                        <option value="female" {{ old('gender', $patient->gender ?? '')=='female'?'selected':'' }}>Female</option>
                        <option value="other"  {{ old('gender', $patient->gender ?? '')=='other'?'selected':'' }}>Other</option>
                    </select>
                    @error('gender')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Blood Group <span style="color:#e53935;">*</span></label>
                    <select name="blood_group" class="form-control @error('blood_group') is-invalid @enderror" required>
                        <option value="">Select blood group</option>
                        @foreach(['A+','A-','B+','B-','O+','O-','AB+','AB-'] as $bg)
                            <option value="{{ $bg }}" {{ old('blood_group', $patient->blood_group ?? '')==$bg?'selected':'' }}>{{ $bg }}</option>
                        @endforeach
                    </select>
                    @error('blood_group')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Address</label>
                <textarea name="address" class="form-control" rows="2" placeholder="Full home address">{{ old('address', $patient->address ?? '') }}</textarea>
            </div>
        </div>
    </div>

    <div class="card" style="margin-bottom:18px;">
        <div class="card-header"><span class="card-title">Medical Information</span></div>
        <div class="card-body">
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Emergency Contact</label>
                    <input type="text" name="emergency_contact" class="form-control"
                           value="{{ old('emergency_contact', $patient->emergency_contact ?? '') }}" placeholder="Name — Phone">
                </div>
                <div class="form-group">
                    <label class="form-label">Allergies</label>
                    <input type="text" name="allergies" class="form-control"
                           value="{{ old('allergies', $patient->allergies ?? '') }}" placeholder="Penicillin, dust...">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Medical History</label>
                <textarea name="medical_history" class="form-control" rows="3"
                          placeholder="Previous conditions, surgeries...">{{ old('medical_history', $patient->medical_history ?? '') }}</textarea>
            </div>
        </div>
    </div>

    <div style="display:flex;gap:12px;justify-content:flex-end;">
        <a href="{{ route('patients.index') }}" class="btn btn-outline">Cancel</a>
        <button type="submit" class="btn btn-primary">
            <i class="fa-solid fa-floppy-disk"></i>
            {{ isset($patient) ? 'Save Changes' : 'Register Patient' }}
        </button>
    </div>
</form>
@endsection