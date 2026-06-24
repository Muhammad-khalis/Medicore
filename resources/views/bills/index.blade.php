@extends('layouts.app')
@section('title', 'Billing')
@section('topbar-title', 'Billing & Invoices')

@section('content')
<div class="page-header">
    <div>
        <h1>Billing</h1>
        <p>Manage patient bills and invoices.</p>
    </div>
    <a href="{{ route('bills.create') }}" class="btn btn-primary">
        <i class="fa-solid fa-plus"></i> New Bill
    </a>
</div>

<!-- Stats -->
<div class="stats-grid" style="margin-bottom:24px;">
    <div class="stat-card">
        <div class="stat-icon green"><i class="fa-solid fa-money-bill-wave"></i></div>
        <div>
            <div class="stat-num">Rs. {{ number_format($total_revenue) }}</div>
            <div class="stat-label">Total Revenue</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon orange"><i class="fa-solid fa-clock"></i></div>
        <div>
            <div class="stat-num">Rs. {{ number_format($total_unpaid) }}</div>
            <div class="stat-label">Unpaid Bills</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fa-solid fa-file-invoice-dollar"></i></div>
        <div>
            <div class="stat-num">{{ \App\Models\Bill::count() }}</div>
            <div class="stat-label">Total Bills</div>
        </div>
    </div>
</div>

<!-- Filter -->
<div class="card" style="margin-bottom:18px;">
    <div class="card-body" style="padding:14px 20px;">
        <form method="GET" style="display:flex;gap:12px;align-items:center;flex-wrap:wrap;">
            <div style="position:relative;flex:1;min-width:180px;">
                <i class="fa-solid fa-magnifying-glass" style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:#94a3b8;"></i>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Patient name or bill number..." class="form-control" style="padding-left:36px;">
            </div>
            <select name="payment_status" class="form-control" style="width:150px;">
                <option value="">All Status</option>
                <option value="paid"    {{ request('payment_status')=='paid'?'selected':'' }}>Paid</option>
                <option value="partial" {{ request('payment_status')=='partial'?'selected':'' }}>Partial</option>
                <option value="unpaid"  {{ request('payment_status')=='unpaid'?'selected':'' }}>Unpaid</option>
            </select>
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-filter"></i> Filter</button>
            @if(request()->hasAny(['search','payment_status']))
                <a href="{{ route('bills.index') }}" class="btn btn-outline">Clear</a>
            @endif
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <span class="card-title">All Bills <span class="badge badge-teal" style="margin-left:8px;">{{ $bills->total() }}</span></span>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>Bill #</th><th>Patient</th><th>Doctor</th><th>Date</th><th>Total</th><th>Paid</th><th>Status</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @forelse($bills as $bill)
                <tr>
                    <td style="font-size:.8rem;font-weight:600;color:#16a094;">{{ $bill->bill_number }}</td>
                    <td>
                        <div style="display:flex;align-items:center;gap:8px;">
                            <div class="avatar">{{ strtoupper(substr($bill->patient->name, 0, 2)) }}</div>
                            <span style="font-weight:500;font-size:.83rem;">{{ $bill->patient->name }}</span>
                        </div>
                    </td>
                    <td style="font-size:.82rem;">{{ $bill->doctor->name }}</td>
                    <td style="font-size:.82rem;">{{ \Carbon\Carbon::parse($bill->bill_date)->format('M d, Y') }}</td>
                    <td style="font-size:.83rem;font-weight:600;">Rs. {{ number_format($bill->total_amount) }}</td>
                    <td style="font-size:.83rem;">Rs. {{ number_format($bill->paid_amount) }}</td>
                    <td>
                        @if($bill->payment_status === 'paid')
                            <span class="badge badge-success">Paid</span>
                        @elseif($bill->payment_status === 'partial')
                            <span class="badge badge-warning">Partial</span>
                        @else
                            <span class="badge badge-danger">Unpaid</span>
                        @endif
                    </td>
                    <td>
                        <div style="display:flex;gap:6px;">
                            <a href="{{ route('bills.show', $bill) }}" class="btn btn-outline btn-sm btn-icon" title="View">
                                <i class="fa-regular fa-eye"></i>
                            </a>
                            <a href="{{ route('bills.print', $bill) }}" class="btn btn-outline btn-sm btn-icon" title="Print" target="_blank">
                                <i class="fa-solid fa-print"></i>
                            </a>
                            <a href="{{ route('bills.edit', $bill) }}" class="btn btn-outline btn-sm btn-icon" title="Edit">
                                <i class="fa-regular fa-pen-to-square"></i>
                            </a>
                            <form method="POST" action="{{ route('bills.destroy', $bill) }}" onsubmit="return confirm('Delete this bill?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm btn-icon"><i class="fa-regular fa-trash-can"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" style="text-align:center;padding:40px;color:#94a3b8;">
                        <i class="fa-solid fa-file-invoice" style="font-size:2rem;display:block;margin-bottom:8px;opacity:.3;"></i>
                        No bills yet. <a href="{{ route('bills.create') }}" style="color:#16a094;">Create first bill</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($bills->hasPages())
    <div style="padding:16px 20px;border-top:1px solid #edf2f7;">{{ $bills->withQueryString()->links() }}</div>
    @endif
</div>
@endsection