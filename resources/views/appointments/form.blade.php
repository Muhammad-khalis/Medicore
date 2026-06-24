@extends('layouts.app')
@section('title', isset($appointment) ? 'Edit Appointment' : 'New Appointment')
@section('topbar-title', isset($appointment) ? 'Edit Appointment' : 'Book Appointment')

@section('content')
<div class="page-header">
    <div>
        <h1>{{ isset($appointment) ? 'Edit Appointment' : 'Book New Appointment' }}</h1>
        <p>{{ isset($appointment) ? 'Update appointment details.' : 'Schedule a new patient appointment.' }}</p>
    </div>
    <a href="{{ route('appointments.index') }}" class="btn btn-outline"><i class="fa-solid fa-arrow-left"></i> Back</a>
</div>

<div style="max-width:700px;">
    <form method="POST" action="{{ isset($appointment) ? route('appointments.update', $appointment) : route('appointments.store') }}">
        @csrf
        @if(isset($appointment)) @method('PUT') @endif

        <div class="card">
            <div class="card-header"><span class="card-title">Appointment Details</span></div>
            <div class="card-body">
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Patient <span style="color:#e53935;">*</span></label>
                        <select name="patient_id" class="form-control @error('patient_id') is-invalid @enderror" required>
                            <option value="">Select patient</option>
                            @foreach($patients as $p)
                                <option value="{{ $p->id }}" {{ old('patient_id', $appointment->patient_id ?? request('patient_id'))==$p->id?'selected':'' }}>
                                    {{ $p->name }} ({{ $p->phone }})
                                </option>
                            @endforeach
                        </select>
                        @error('patient_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Doctor <span style="color:#e53935;">*</span></label>
                        <select name="doctor_id" class="form-control @error('doctor_id') is-invalid @enderror" required>
                            <option value="">Select doctor</option>
                            @foreach($doctors as $d)
                                <option value="{{ $d->id }}" {{ old('doctor_id', $appointment->doctor_id ?? '')==$d->id?'selected':'' }}>
                                    {{ $d->name }} — {{ $d->specialization }}
                                </option>
                            @endforeach
                        </select>
                        @error('doctor_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Date & Time <span style="color:#e53935;">*</span></label>
                        <input type="datetime-local" name="appointment_date"
                               class="form-control @error('appointment_date') is-invalid @enderror"
                               value="{{ old('appointment_date', isset($appointment) ? \Carbon\Carbon::parse($appointment->appointment_date)->format('Y-m-d\TH:i') : '') }}"
                               required>
                        @error('appointment_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-control">
                            @foreach(['pending','confirmed','completed','cancelled'] as $s)
                                <option value="{{ $s }}" {{ old('status', $appointment->status ?? 'pending')==$s?'selected':'' }}>{{ ucfirst($s) }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Reason for Visit <span style="color:#e53935;">*</span></label>
                    <textarea name="reason" class="form-control @error('reason') is-invalid @enderror"
                              rows="3" required placeholder="Describe the symptoms or reason...">{{ old('reason', $appointment->reason ?? '') }}</textarea>
                    @error('reason')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Doctor's Notes (optional)</label>
                    <textarea name="notes" class="form-control" rows="2"
                              placeholder="Prescription, follow-up, diagnosis...">{{ old('notes', $appointment->notes ?? '') }}</textarea>
                </div>

                <div style="display:flex;gap:12px;justify-content:flex-end;margin-top:8px;">
                    <a href="{{ route('appointments.index') }}" class="btn btn-outline">Cancel</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-floppy-disk"></i>
                        {{ isset($appointment) ? 'Update Appointment' : 'Book Appointment' }}
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection