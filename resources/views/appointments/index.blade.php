@extends('layouts.app')
@section('title', 'Appointments')
@section('topbar-title', 'Appointments')

@section('content')
<div class="page-header">
    <div>
        <h1>Appointments</h1>
        <p>Schedule and manage all clinic appointments.</p>
    </div>
    <a href="{{ route('appointments.create') }}" class="btn btn-primary">
        <i class="fa-solid fa-plus"></i> New Appointment
    </a>
</div>

<div class="card" style="margin-bottom:18px;">
    <div class="card-body" style="padding:14px 20px;">
        <form method="GET" style="display:flex;gap:12px;flex-wrap:wrap;align-items:center;">
            <div style="position:relative;flex:1;min-width:180px;">
                <i class="fa-solid fa-magnifying-glass" style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:#94a3b8;font-size:.85rem;"></i>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Patient or doctor name..." class="form-control" style="padding-left:36px;">
            </div>
            <input type="date" name="date" value="{{ request('date') }}" class="form-control" style="width:160px;">
            <select name="status" class="form-control" style="width:140px;">
                <option value="">All Status</option>
                <option value="pending"   {{ request('status')=='pending'?'selected':'' }}>Pending</option>
                <option value="confirmed" {{ request('status')=='confirmed'?'selected':'' }}>Confirmed</option>
                <option value="completed" {{ request('status')=='completed'?'selected':'' }}>Completed</option>
                <option value="cancelled" {{ request('status')=='cancelled'?'selected':'' }}>Cancelled</option>
            </select>
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-filter"></i> Filter</button>
            @if(request()->hasAny(['search','date','status']))
                <a href="{{ route('appointments.index') }}" class="btn btn-outline">Clear</a>
            @endif
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <span class="card-title">All Appointments <span class="badge badge-teal" style="margin-left:8px;">{{ $appointments->total() }}</span></span>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>#</th><th>Patient</th><th>Doctor</th><th>Date & Time</th><th>Reason</th><th>Status</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @forelse($appointments as $appt)
                <tr>
                    <td style="color:#94a3b8;font-size:.78rem;">{{ $appt->id }}</td>
                    <td>
                        <div style="display:flex;align-items:center;gap:8px;">
                            <div class="avatar">{{ strtoupper(substr($appt->patient->name, 0, 2)) }}</div>
                            <span style="font-weight:500;font-size:.83rem;">{{ $appt->patient->name }}</span>
                        </div>
                    </td>
                    <td style="font-size:.83rem;">{{ $appt->doctor->name }}</td>
                    <td style="font-size:.82rem;">
                        <div>{{ \Carbon\Carbon::parse($appt->appointment_date)->format('M d, Y') }}</div>
                        <div style="color:#94a3b8;font-size:.72rem;">{{ \Carbon\Carbon::parse($appt->appointment_date)->format('h:i A') }}</div>
                    </td>
                    <td style="font-size:.82rem;color:#5a6a7a;">{{ Str::limit($appt->reason, 35) }}</td>
                    <td>
                        @if($appt->status === 'completed') <span class="badge badge-success">Completed</span>
                        @elseif($appt->status === 'pending') <span class="badge badge-warning">Pending</span>
                        @elseif($appt->status === 'cancelled') <span class="badge badge-danger">Cancelled</span>
                        @else <span class="badge badge-info">{{ ucfirst($appt->status) }}</span>
                        @endif
                    </td>
                    <td>
                        <div style="display:flex;gap:6px;">
                            <a href="{{ route('appointments.edit', $appt) }}" class="btn btn-outline btn-sm btn-icon" title="Edit">
                                <i class="fa-regular fa-pen-to-square"></i>
                            </a>
                            @if($appt->status === 'pending')
                            <form method="POST" action="{{ route('appointments.complete', $appt) }}">
                                @csrf @method('PATCH')
                                <button type="submit" class="btn btn-sm" style="background:#e8f5e9;color:#2e7d32;" title="Complete">
                                    <i class="fa-solid fa-check"></i>
                                </button>
                            </form>
                            @endif
                            <form method="POST" action="{{ route('appointments.destroy', $appt) }}" onsubmit="return confirm('Delete this appointment?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm btn-icon">
                                    <i class="fa-regular fa-trash-can"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align:center;padding:40px;color:#94a3b8;">
                        <i class="fa-solid fa-calendar-xmark" style="font-size:2rem;display:block;margin-bottom:8px;opacity:.3;"></i>
                        No appointments found.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($appointments->hasPages())
    <div style="padding:16px 20px;border-top:1px solid #edf2f7;">
        {{ $appointments->withQueryString()->links() }}
    </div>
    @endif
</div>
@endsection