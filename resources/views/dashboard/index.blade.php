@extends('layouts.app')
@section('title', 'Dashboard')
@section('topbar-title', 'Dashboard')

@section('content')
<div class="page-header">
    <div>
        <h1>Good {{ date('H') < 12 ? 'morning' : (date('H') < 17 ? 'afternoon' : 'evening') }}, {{ explode(' ', auth()->user()->name)[0] }} 👋</h1>
        <p>Here's what's happening at the clinic today, {{ date('l, F j') }}.</p>
    </div>
    <a href="{{ route('appointments.create') }}" class="btn btn-primary">
        <i class="fa-solid fa-plus"></i> New Appointment
    </a>
</div>

<!-- STAT CARDS -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon teal"><i class="fa-solid fa-hospital-user"></i></div>
        <div>
            <div class="stat-num">{{ $stats['total_patients'] }}</div>
            <div class="stat-label">Total Patients</div>
            <div class="stat-delta up"><i class="fa-solid fa-arrow-trend-up"></i> +{{ $stats['new_patients_month'] }} this month</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fa-solid fa-user-doctor"></i></div>
        <div>
            <div class="stat-num">{{ $stats['total_doctors'] }}</div>
            <div class="stat-label">Active Doctors</div>
            <div class="stat-delta up"><i class="fa-solid fa-circle-check"></i> All on duty</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon orange"><i class="fa-solid fa-calendar-check"></i></div>
        <div>
            <div class="stat-num">{{ $stats['today_appointments'] }}</div>
            <div class="stat-label">Today's Appointments</div>
            <div class="stat-delta up">{{ $stats['pending_appointments'] }} pending</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i class="fa-solid fa-check-double"></i></div>
        <div>
            <div class="stat-num">{{ $stats['completed_appointments'] }}</div>
            <div class="stat-label">Completed Today</div>
            <div class="stat-delta up"><i class="fa-solid fa-arrow-trend-up"></i> On track</div>
        </div>
    </div>
</div>

<!-- CHARTS -->
<div style="display:grid;grid-template-columns:2fr 1fr;gap:18px;margin-bottom:24px;">
    <div class="card">
        <div class="card-header">
            <span class="card-title">Monthly Appointments</span>
            <span class="badge badge-teal">Last 6 months</span>
        </div>
        <div class="card-body">
            <canvas id="appointmentsChart" height="120"></canvas>
        </div>
    </div>
    <div class="card">
        <div class="card-header"><span class="card-title">Appointment Status</span></div>
        <div class="card-body" style="display:flex;flex-direction:column;align-items:center;">
            <canvas id="statusChart" style="max-width:180px;max-height:180px;"></canvas>
            <div style="margin-top:16px;width:100%;">
                <div style="display:flex;justify-content:space-between;font-size:.78rem;margin-bottom:6px;">
                    <span><span style="display:inline-block;width:10px;height:10px;border-radius:50%;background:#16a094;margin-right:6px;"></span>Completed</span>
                    <strong>{{ $stats['completed_appointments'] }}</strong>
                </div>
                <div style="display:flex;justify-content:space-between;font-size:.78rem;margin-bottom:6px;">
                    <span><span style="display:inline-block;width:10px;height:10px;border-radius:50%;background:#fb8c00;margin-right:6px;"></span>Pending</span>
                    <strong>{{ $stats['pending_appointments'] }}</strong>
                </div>
                <div style="display:flex;justify-content:space-between;font-size:.78rem;">
                    <span><span style="display:inline-block;width:10px;height:10px;border-radius:50%;background:#e53935;margin-right:6px;"></span>Cancelled</span>
                    <strong>{{ $stats['cancelled_appointments'] }}</strong>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- TABLES -->
<div style="display:grid;grid-template-columns:1fr 1fr;gap:18px;">
    <div class="card">
        <div class="card-header">
            <span class="card-title">Recent Appointments</span>
            <a href="{{ route('appointments.index') }}" class="btn btn-outline btn-sm">View all</a>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>Patient</th><th>Doctor</th><th>Time</th><th>Status</th></tr>
                </thead>
                <tbody>
                    @forelse($recent_appointments as $appt)
                    <tr>
                        <td>
                            <div style="display:flex;align-items:center;gap:8px;">
                                <div class="avatar">{{ strtoupper(substr($appt->patient->name, 0, 2)) }}</div>
                                <span style="font-weight:500;font-size:.83rem;">{{ $appt->patient->name }}</span>
                            </div>
                        </td>
                        <td style="font-size:.82rem;color:#5a6a7a;">{{ $appt->doctor->name }}</td>
                        <td style="font-size:.8rem;color:#5a6a7a;">{{ \Carbon\Carbon::parse($appt->appointment_date)->format('h:i A') }}</td>
                        <td>
                            @if($appt->status === 'completed') <span class="badge badge-success">Completed</span>
                            @elseif($appt->status === 'pending') <span class="badge badge-warning">Pending</span>
                            @elseif($appt->status === 'cancelled') <span class="badge badge-danger">Cancelled</span>
                            @else <span class="badge badge-info">{{ ucfirst($appt->status) }}</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" style="text-align:center;color:#94a3b8;padding:24px;">No appointments today</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <span class="card-title">Recent Patients</span>
            <a href="{{ route('patients.create') }}" class="btn btn-outline btn-sm">+ Add</a>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>Name</th><th>Age</th><th>Blood</th><th>Action</th></tr>
                </thead>
                <tbody>
                    @forelse($recent_patients as $pt)
                    <tr>
                        <td>
                            <div style="display:flex;align-items:center;gap:8px;">
                                <div class="avatar">{{ strtoupper(substr($pt->name, 0, 2)) }}</div>
                                <div>
                                    <div style="font-weight:500;font-size:.83rem;">{{ $pt->name }}</div>
                                    <div style="font-size:.72rem;color:#94a3b8;">{{ $pt->phone }}</div>
                                </div>
                            </div>
                        </td>
                        <td style="font-size:.82rem;">{{ $pt->age }}</td>
                        <td><span class="badge badge-danger" style="font-size:.68rem;">{{ $pt->blood_group }}</span></td>
                        <td>
                            <a href="{{ route('patients.show', $pt) }}" class="btn btn-outline btn-sm btn-icon">
                                <i class="fa-regular fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" style="text-align:center;color:#94a3b8;padding:24px;">No patients yet</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const ctx1 = document.getElementById('appointmentsChart').getContext('2d');
new Chart(ctx1, {
    type: 'bar',
    data: {
        labels: {!! json_encode($chart_labels) !!},
        datasets: [{
            label: 'Appointments',
            data: {!! json_encode($chart_data) !!},
            backgroundColor: 'rgba(22,160,148,.15)',
            borderColor: '#16a094',
            borderWidth: 2,
            borderRadius: 6,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, grid: { color: '#f0f4f8' } },
            x: { grid: { display: false } }
        }
    }
});

const ctx2 = document.getElementById('statusChart').getContext('2d');
new Chart(ctx2, {
    type: 'doughnut',
    data: {
        labels: ['Completed', 'Pending', 'Cancelled'],
        datasets: [{
            data: [{{ $stats['completed_appointments'] }}, {{ $stats['pending_appointments'] }}, {{ $stats['cancelled_appointments'] }}],
            backgroundColor: ['#16a094', '#fb8c00', '#e53935'],
            borderWidth: 0,
        }]
    },
    options: { cutout: '70%', plugins: { legend: { display: false } }, responsive: true }
});
</script>
@endpush