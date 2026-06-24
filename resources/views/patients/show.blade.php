@extends('layouts.app')
@section('title', $patient->name)
@section('topbar-title', 'Patient Profile')

@section('content')
<div class="page-header">
    <div>
        <h1>{{ $patient->name }}</h1>
        <p>Patient ID #{{ $patient->id }} — Registered {{ $patient->created_at->diffForHumans() }}</p>
    </div>
    <div style="display:flex;gap:10px;">
        <a href="{{ route('appointments.create', ['patient_id' => $patient->id]) }}" class="btn btn-primary">
            <i class="fa-solid fa-calendar-plus"></i> Book Appointment
        </a>
        <a href="{{ route('patients.edit', $patient) }}" class="btn btn-outline">
            <i class="fa-regular fa-pen-to-square"></i> Edit
        </a>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 2fr;gap:18px;">
    <div>
        <div class="card" style="margin-bottom:18px;">
            <div class="card-body" style="text-align:center;padding:28px;">
                <div style="width:72px;height:72px;background:var(--teal-100);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 12px;font-size:1.5rem;font-weight:700;color:#0f5c57;">
                    {{ strtoupper(substr($patient->name, 0, 2)) }}
                </div>
                <div style="font-weight:700;font-size:1.05rem;">{{ $patient->name }}</div>
                <div style="font-size:.8rem;color:#5a6a7a;margin-top:4px;">{{ $patient->email ?? '—' }}</div>
                <div style="margin-top:12px;">
                    <span class="badge badge-danger">{{ $patient->blood_group }}</span>
                    <span class="badge badge-teal" style="margin-left:6px;">{{ ucfirst($patient->gender) }}</span>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header"><span class="card-title">Basic Info</span></div>
            <div class="card-body" style="padding:0;">
                @foreach([
                    ['fa-cake-candles', 'Age', $patient->age.' years'],
                    ['fa-phone', 'Phone', $patient->phone],
                    ['fa-location-dot', 'Address', $patient->address ?? '—'],
                    ['fa-phone-volume', 'Emergency', $patient->emergency_contact ?? '—'],
                ] as $item)
                <div style="display:flex;gap:12px;padding:11px 18px;border-bottom:1px solid #f0f4f8;font-size:.83rem;">
                    <i class="fa-solid {{ $item[0] }}" style="color:#16a094;width:16px;margin-top:2px;"></i>
                    <div>
                        <div style="color:#94a3b8;font-size:.72rem;">{{ $item[1] }}</div>
                        {{ $item[2] }}
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <div>
        @if($patient->allergies || $patient->medical_history)
        <div class="card" style="margin-bottom:18px;">
            <div class="card-header"><span class="card-title">Medical Details</span></div>
            <div class="card-body">
                @if($patient->allergies)
                <div style="margin-bottom:12px;">
                    <div style="font-size:.75rem;font-weight:600;color:#94a3b8;margin-bottom:6px;text-transform:uppercase;">Allergies</div>
                    <span class="badge badge-danger">{{ $patient->allergies }}</span>
                </div>
                @endif
                @if($patient->medical_history)
                <div>
                    <div style="font-size:.75rem;font-weight:600;color:#94a3b8;margin-bottom:6px;text-transform:uppercase;">Medical History</div>
                    <p style="font-size:.85rem;line-height:1.6;">{{ $patient->medical_history }}</p>
                </div>
                @endif
            </div>
        </div>
        @endif

        <div class="card">
            <div class="card-header">
                <span class="card-title">Appointment History</span>
                <span class="badge badge-teal">{{ $patient->appointments->count() }} total</span>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr><th>Date</th><th>Doctor</th><th>Reason</th><th>Status</th></tr>
                    </thead>
                    <tbody>
                        @forelse($patient->appointments()->with('doctor')->latest()->take(10)->get() as $appt)
                        <tr>
                            <td style="font-size:.82rem;">{{ \Carbon\Carbon::parse($appt->appointment_date)->format('M d, Y h:i A') }}</td>
                            <td style="font-size:.82rem;">{{ $appt->doctor->name }}</td>
                            <td style="font-size:.82rem;color:#5a6a7a;">{{ Str::limit($appt->reason, 30) }}</td>
                            <td>
                                @if($appt->status === 'completed') <span class="badge badge-success">Completed</span>
                                @elseif($appt->status === 'pending') <span class="badge badge-warning">Pending</span>
                                @elseif($appt->status === 'cancelled') <span class="badge badge-danger">Cancelled</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" style="text-align:center;padding:24px;color:#94a3b8;">No appointments yet</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection