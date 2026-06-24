@extends('layouts.app')
@section('title', isset($medicalRecord) ? 'Edit Record' : 'New Medical Record')
@section('topbar-title', 'Medical Record')

@section('content')
@php $mr = $medicalRecord ?? null; @endphp

<div class="page-header">
    <div>
        <h1>{{ $mr ? 'Edit Record' : 'New Medical Record' }}</h1>
        <p>{{ $mr ? 'Update visit details.' : 'Record patient visit, diagnosis and prescription.' }}</p>
    </div>
    <a href="{{ route('medical-records.index') }}" class="btn btn-outline"><i class="fa-solid fa-arrow-left"></i> Back</a>
</div>

<form method="POST" action="{{ $mr ? route('medical-records.update', $mr) : route('medical-records.store') }}">
    @csrf
    @if($mr) @method('PUT') @endif

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:18px;margin-bottom:18px;">

        <!-- Left: Visit Info -->
        <div class="card">
            <div class="card-header"><span class="card-title"><i class="fa-solid fa-user" style="color:#16a094;margin-right:6px;"></i>Visit Info</span></div>
            <div class="card-body">
                <div class="form-group">
                    <label class="form-label">Patient <span style="color:#e53935;">*</span></label>
                    <select name="patient_id" class="form-control @error('patient_id') is-invalid @enderror" required>
                        <option value="">Select patient</option>
                        @foreach($patients as $p)
                            <option value="{{ $p->id }}" {{ old('patient_id', $mr?->patient_id ?? $selected_patient ?? '')==$p->id?'selected':'' }}>
                                {{ $p->name }}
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
                            <option value="{{ $d->id }}" {{ old('doctor_id', $mr?->doctor_id ?? '')==$d->id?'selected':'' }}>
                                {{ $d->name }} — {{ $d->specialization }}
                            </option>
                        @endforeach
                    </select>
                    @error('doctor_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Visit Date <span style="color:#e53935;">*</span></label>
                    <input type="date" name="visit_date"
                           class="form-control @error('visit_date') is-invalid @enderror"
                           value="{{ old('visit_date', $mr?->visit_date ?? date('Y-m-d')) }}" required>
                    @error('visit_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Linked Appointment</label>
                    <select name="appointment_id" class="form-control">
                        <option value="">None</option>
                        @foreach($appointments as $a)
                            <option value="{{ $a->id }}" {{ old('appointment_id', $mr?->appointment_id ?? '')==$a->id?'selected':'' }}>
                                {{ $a->patient->name }} — {{ \Carbon\Carbon::parse($a->appointment_date)->format('M d, Y') }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <!-- Right: Vitals -->
        <div class="card">
            <div class="card-header"><span class="card-title"><i class="fa-solid fa-heart-pulse" style="color:#16a094;margin-right:6px;"></i>Vital Signs</span></div>
            <div class="card-body">
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Blood Pressure</label>
                        <input type="text" name="blood_pressure" class="form-control"
                               value="{{ old('blood_pressure', $mr?->blood_pressure ?? '') }}"
                               placeholder="120/80 mmHg">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Temperature</label>
                        <input type="text" name="temperature" class="form-control"
                               value="{{ old('temperature', $mr?->temperature ?? '') }}"
                               placeholder="98.6°F">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Weight</label>
                        <input type="text" name="weight" class="form-control"
                               value="{{ old('weight', $mr?->weight ?? '') }}"
                               placeholder="70 kg">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Pulse</label>
                        <input type="text" name="pulse" class="form-control"
                               value="{{ old('pulse', $mr?->pulse ?? '') }}"
                               placeholder="72 bpm">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Follow Up Required?</label>
                    <select name="follow_up" class="form-control" id="followUpSelect">
                        <option value="no"  {{ old('follow_up', $mr?->follow_up ?? 'no')=='no'?'selected':'' }}>No</option>
                        <option value="yes" {{ old('follow_up', $mr?->follow_up ?? '')=='yes'?'selected':'' }}>Yes</option>
                    </select>
                </div>

                <div class="form-group" id="followUpDate"
                     style="{{ old('follow_up', $mr?->follow_up ?? 'no')=='yes' ? '' : 'display:none;' }}">
                    <label class="form-label">Follow Up Date</label>
                    <input type="date" name="follow_up_date" class="form-control"
                           value="{{ old('follow_up_date', $mr?->follow_up_date ?? '') }}">
                </div>
            </div>
        </div>
    </div>

    <!-- Clinical Details -->
    <div class="card" style="margin-bottom:18px;">
        <div class="card-header"><span class="card-title"><i class="fa-solid fa-notes-medical" style="color:#16a094;margin-right:6px;"></i>Clinical Details</span></div>
        <div class="card-body">
            <div class="form-group">
                <label class="form-label">Symptoms</label>
                <textarea name="symptoms" class="form-control" rows="2"
                          placeholder="Patient reported symptoms...">{{ old('symptoms', $mr?->symptoms ?? '') }}</textarea>
            </div>

            <div class="form-group">
                <label class="form-label">Diagnosis <span style="color:#e53935;">*</span></label>
                <textarea name="diagnosis" class="form-control @error('diagnosis') is-invalid @enderror"
                          rows="3" required
                          placeholder="Doctor's diagnosis...">{{ old('diagnosis', $mr?->diagnosis ?? '') }}</textarea>
                @error('diagnosis')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label class="form-label">Prescription / Medicines</label>
                <textarea name="prescription" class="form-control" rows="3"
                          placeholder="Tab. Paracetamol 500mg — 1 tablet 3x daily...">{{ old('prescription', $mr?->prescription ?? '') }}</textarea>
            </div>

            <div class="form-group">
                <label class="form-label">Additional Notes</label>
                <textarea name="notes" class="form-control" rows="2"
                          placeholder="Any extra instructions...">{{ old('notes', $mr?->notes ?? '') }}</textarea>
            </div>
        </div>
    </div>

    <div style="display:flex;gap:12px;justify-content:flex-end;">
        <a href="{{ route('medical-records.index') }}" class="btn btn-outline">Cancel</a>
        <button type="submit" class="btn btn-primary">
            <i class="fa-solid fa-floppy-disk"></i>
            {{ $mr ? 'Update Record' : 'Save Record' }}
        </button>
    </div>
</form>

@push('scripts')
<script>
document.getElementById('followUpSelect').addEventListener('change', function() {
    document.getElementById('followUpDate').style.display = this.value === 'yes' ? 'block' : 'none';
});
</script>
@endpush
@endsection