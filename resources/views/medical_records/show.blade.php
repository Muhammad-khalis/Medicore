@extends('layouts.app')
@section('title', 'Medical Record')
@section('topbar-title', 'Medical Record Detail')

@section('content')
<div class="page-header">
    <div>
        <h1>{{ $medicalRecord->patient->name }}</h1>
        <p>Visit on {{ \Carbon\Carbon::parse($medicalRecord->visit_date)->format('l, F j, Y') }}</p>
    </div>
    <div style="display:flex;gap:10px;">
        <a href="{{ route('medical-records.print', $medicalRecord) }}" class="btn btn-outline" target="_blank">
            <i class="fa-solid fa-print"></i> Print
        </a>
        <a href="{{ route('medical-records.edit', $medicalRecord) }}" class="btn btn-primary">
            <i class="fa-regular fa-pen-to-square"></i> Edit
        </a>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:18px;margin-bottom:18px;">
    <div class="card">
        <div class="card-header"><span class="card-title">Patient & Doctor</span></div>
        <div class="card-body" style="padding:0;">
            @foreach([
                ['fa-hospital-user','Patient',$medicalRecord->patient->name],
                ['fa-user-doctor','Doctor',$medicalRecord->doctor->name.' — '.$medicalRecord->doctor->specialization],
                ['fa-calendar','Visit Date',\Carbon\Carbon::parse($medicalRecord->visit_date)->format('M d, Y')],
                ['fa-droplet','Blood Group',$medicalRecord->patient->blood_group],
            ] as $item)
            <div style="display:flex;gap:12px;padding:12px 18px;border-bottom:1px solid #f0f4f8;font-size:.84rem;">
                <i class="fa-solid {{ $item[0] }}" style="color:#16a094;width:16px;margin-top:2px;"></i>
                <div><div style="color:#94a3b8;font-size:.72rem;">{{ $item[1] }}</div>{{ $item[2] }}</div>
            </div>
            @endforeach
        </div>
    </div>

    <div class="card">
        <div class="card-header"><span class="card-title">Vital Signs</span></div>
        <div class="card-body">
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                @foreach([
                    ['fa-heart','Blood Pressure',$medicalRecord->blood_pressure ?? '—'],
                    ['fa-thermometer','Temperature',$medicalRecord->temperature ?? '—'],
                    ['fa-weight-scale','Weight',$medicalRecord->weight ?? '—'],
                    ['fa-wave-square','Pulse',$medicalRecord->pulse ?? '—'],
                ] as $v)
                <div style="background:#f8fafc;border-radius:8px;padding:12px;text-align:center;">
                    <i class="fa-solid {{ $v[0] }}" style="color:#16a094;font-size:1.1rem;"></i>
                    <div style="font-size:.68rem;color:#94a3b8;margin-top:4px;">{{ $v[1] }}</div>
                    <div style="font-weight:700;font-size:.95rem;margin-top:2px;">{{ $v[2] }}</div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<div class="card" style="margin-bottom:18px;">
    <div class="card-header"><span class="card-title">Clinical Details</span></div>
    <div class="card-body">
        @if($medicalRecord->symptoms)
        <div style="margin-bottom:16px;">
            <div style="font-size:.75rem;font-weight:600;color:#94a3b8;text-transform:uppercase;margin-bottom:6px;">Symptoms</div>
            <p style="font-size:.85rem;line-height:1.6;">{{ $medicalRecord->symptoms }}</p>
        </div>
        @endif
        <div style="margin-bottom:16px;">
            <div style="font-size:.75rem;font-weight:600;color:#94a3b8;text-transform:uppercase;margin-bottom:6px;">Diagnosis</div>
            <p style="font-size:.85rem;line-height:1.6;background:#f0faf9;padding:12px;border-radius:8px;border-left:3px solid #16a094;">{{ $medicalRecord->diagnosis }}</p>
        </div>
        @if($medicalRecord->prescription)
        <div style="margin-bottom:16px;">
            <div style="font-size:.75rem;font-weight:600;color:#94a3b8;text-transform:uppercase;margin-bottom:6px;">Prescription</div>
            <pre style="font-size:.84rem;line-height:1.8;white-space:pre-wrap;background:#fff8e1;padding:12px;border-radius:8px;border-left:3px solid #fb8c00;">{{ $medicalRecord->prescription }}</pre>
        </div>
        @endif
        @if($medicalRecord->follow_up === 'yes')
        <div style="background:#fff3e0;padding:12px 16px;border-radius:8px;border-left:3px solid #fb8c00;font-size:.84rem;">
            <i class="fa-solid fa-calendar-check" style="color:#fb8c00;margin-right:6px;"></i>
            <strong>Follow-up required</strong> on {{ \Carbon\Carbon::parse($medicalRecord->follow_up_date)->format('M d, Y') }}
        </div>
        @endif
    </div>
</div>
@endsection