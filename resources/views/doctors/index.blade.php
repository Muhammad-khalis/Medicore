@extends('layouts.app')
@section('title', 'Doctors')
@section('topbar-title', 'Doctor Management')

@section('content')
<div class="page-header">
    <div>
        <h1>Doctors</h1>
        <p>Manage medical staff and their specializations.</p>
    </div>
    <a href="{{ route('doctors.create') }}" class="btn btn-primary">
        <i class="fa-solid fa-plus"></i> Add Doctor
    </a>
</div>

<div class="card" style="margin-bottom:18px;">
    <div class="card-body" style="padding:14px 20px;">
        <form method="GET" style="display:flex;gap:12px;align-items:center;">
            <div style="position:relative;flex:1;min-width:200px;">
                <i class="fa-solid fa-magnifying-glass" style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:#94a3b8;"></i>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Search by name or specialization..." class="form-control" style="padding-left:36px;">
            </div>
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-filter"></i> Search</button>
            @if(request('search'))<a href="{{ route('doctors.index') }}" class="btn btn-outline">Clear</a>@endif
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <span class="card-title">Medical Staff <span class="badge badge-teal" style="margin-left:8px;">{{ $doctors->total() }}</span></span>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>Doctor</th><th>Specialization</th><th>Qualification</th><th>Experience</th><th>Status</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @forelse($doctors as $doctor)
                <tr>
                    <td>
                        <div style="display:flex;align-items:center;gap:10px;">
                            <div class="avatar" style="background:#e3f2fd;color:#1565c0;width:38px;height:38px;">
                                {{ strtoupper(substr($doctor->name, 0, 2)) }}
                            </div>
                            <div>
                                <div style="font-weight:600;font-size:.85rem;">{{ $doctor->name }}</div>
                                <div style="font-size:.72rem;color:#94a3b8;">{{ $doctor->email }}</div>
                            </div>
                        </div>
                    </td>
                    <td><span class="badge badge-info">{{ $doctor->specialization }}</span></td>
                    <td style="font-size:.82rem;">{{ $doctor->qualification ?? '—' }}</td>
                    <td style="font-size:.82rem;">{{ $doctor->experience_years }} yrs</td>
                    <td>
                        @if($doctor->status === 'active')
                            <span class="badge badge-success">Active</span>
                        @else
                            <span class="badge badge-danger">Inactive</span>
                        @endif
                    </td>
                    <td>
                        <div style="display:flex;gap:6px;">
                            <a href="{{ route('doctors.edit', $doctor) }}" class="btn btn-outline btn-sm btn-icon" title="Edit">
                                <i class="fa-regular fa-pen-to-square"></i>
                            </a>
                            <form method="POST" action="{{ route('doctors.destroy', $doctor) }}" onsubmit="return confirm('Remove {{ $doctor->name }}?')">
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
                    <td colspan="6" style="text-align:center;padding:40px;color:#94a3b8;">
                        <i class="fa-solid fa-user-doctor" style="font-size:2rem;display:block;margin-bottom:8px;opacity:.3;"></i>
                        No doctors found. <a href="{{ route('doctors.create') }}" style="color:#16a094;">Add first doctor</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($doctors->hasPages())
    <div style="padding:16px 20px;border-top:1px solid #edf2f7;">{{ $doctors->withQueryString()->links() }}</div>
    @endif
</div>
@endsection