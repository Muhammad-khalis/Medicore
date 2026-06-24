@extends('layouts.app')
@section('title', 'Medical Records')
@section('topbar-title', 'Medical Records')

@section('content')
<div class="page-header">
    <div>
        <h1>Medical Records</h1>
        <p>Patient visit history, diagnosis and prescriptions.</p>
    </div>
    <a href="{{ route('medical-records.create') }}" class="btn btn-primary">
        <i class="fa-solid fa-plus"></i> New Record
    </a>
</div>

<div class="card" style="margin-bottom:18px;">
    <div class="card-body" style="padding:14px 20px;">
        <form method="GET" style="display:flex;gap:12px;align-items:center;">
            <div style="position:relative;flex:1;min-width:200px;">
                <i class="fa-solid fa-magnifying-glass" style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:#94a3b8;"></i>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Search by patient name..." class="form-control" style="padding-left:36px;">
            </div>
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-filter"></i> Search</button>
            @if(request('search'))<a href="{{ route('medical-records.index') }}" class="btn btn-outline">Clear</a>@endif
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <span class="card-title">All Records <span class="badge badge-teal" style="margin-left:8px;">{{ $records->total() }}</span></span>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>Patient</th><th>Doctor</th><th>Visit Date</th><th>Diagnosis</th><th>Follow Up</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @forelse($records as $record)
                <tr>
                    <td>
                        <div style="display:flex;align-items:center;gap:8px;">
                            <div class="avatar">{{ strtoupper(substr($record->patient->name, 0, 2)) }}</div>
                            <div>
                                <div style="font-weight:600;font-size:.85rem;">{{ $record->patient->name }}</div>
                                <div style="font-size:.72rem;color:#94a3b8;">{{ $record->patient->blood_group }}</div>
                            </div>
                        </div>
                    </td>
                    <td style="font-size:.83rem;">{{ $record->doctor->name }}</td>
                    <td style="font-size:.82rem;">{{ \Carbon\Carbon::parse($record->visit_date)->format('M d, Y') }}</td>
                    <td style="font-size:.82rem;color:#5a6a7a;">{{ Str::limit($record->diagnosis, 40) }}</td>
                    <td>
                        @if($record->follow_up === 'yes')
                            <span class="badge badge-warning">{{ \Carbon\Carbon::parse($record->follow_up_date)->format('M d') }}</span>
                        @else
                            <span class="badge badge-success">No</span>
                        @endif
                    </td>
                    <td>
                        <div style="display:flex;gap:6px;">
                            <a href="{{ route('medical-records.show', $record) }}" class="btn btn-outline btn-sm btn-icon" title="View">
                                <i class="fa-regular fa-eye"></i>
                            </a>
                            <a href="{{ route('medical-records.print', $record) }}" class="btn btn-outline btn-sm btn-icon" title="Print" target="_blank">
                                <i class="fa-solid fa-print"></i>
                            </a>
                            <a href="{{ route('medical-records.edit', $record) }}" class="btn btn-outline btn-sm btn-icon" title="Edit">
                                <i class="fa-regular fa-pen-to-square"></i>
                            </a>
                            <form method="POST" action="{{ route('medical-records.destroy', $record) }}" onsubmit="return confirm('Delete this record?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm btn-icon"><i class="fa-regular fa-trash-can"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align:center;padding:40px;color:#94a3b8;">
                        <i class="fa-solid fa-file-medical" style="font-size:2rem;display:block;margin-bottom:8px;opacity:.3;"></i>
                        No records yet. <a href="{{ route('medical-records.create') }}" style="color:#16a094;">Add first record</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($records->hasPages())
    <div style="padding:16px 20px;border-top:1px solid #edf2f7;">{{ $records->withQueryString()->links() }}</div>
    @endif
</div>
@endsection