@extends('layouts.app')
@section('title', 'Bill Detail')
@section('topbar-title', 'Bill Detail')

@section('content')
<div class="page-header">
    <div>
        <h1>{{ $bill->bill_number }}</h1>
        <p>{{ $bill->patient->name }} — {{ \Carbon\Carbon::parse($bill->bill_date)->format('F j, Y') }}</p>
    </div>
    <div style="display:flex;gap:10px;">
        <a href="{{ route('bills.print', $bill) }}" class="btn btn-outline" target="_blank">
            <i class="fa-solid fa-print"></i> Print
        </a>
        <a href="{{ route('bills.edit', $bill) }}" class="btn btn-primary">
            <i class="fa-regular fa-pen-to-square"></i> Edit
        </a>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:18px;margin-bottom:18px;">
    <div class="card">
        <div class="card-header"><span class="card-title">Patient & Doctor</span></div>
        <div class="card-body" style="padding:0;">
            @foreach([
                ['fa-hospital-user','Patient',$bill->patient->name],
                ['fa-user-doctor','Doctor',$bill->doctor->name],
                ['fa-calendar','Bill Date',\Carbon\Carbon::parse($bill->bill_date)->format('M d, Y')],
                ['fa-credit-card','Payment',ucfirst($bill->payment_method)],
            ] as $item)
            <div style="display:flex;gap:12px;padding:12px 18px;border-bottom:1px solid #f0f4f8;font-size:.84rem;">
                <i class="fa-solid {{ $item[0] }}" style="color:#16a094;width:16px;margin-top:2px;"></i>
                <div><div style="color:#94a3b8;font-size:.72rem;">{{ $item[1] }}</div>{{ $item[2] }}</div>
            </div>
            @endforeach
        </div>
    </div>

    <div class="card">
        <div class="card-header"><span class="card-title">Payment Summary</span></div>
        <div class="card-body">
            @foreach([
                ['Consultation Fee','consultation_fee'],
                ['Medicine Charges','medicine_charges'],
                ['Lab Charges','lab_charges'],
                ['Other Charges','other_charges'],
            ] as $row)
            <div style="display:flex;justify-content:space-between;font-size:.84rem;margin-bottom:8px;">
                <span style="color:#5a6a7a;">{{ $row[0] }}</span>
                <span>Rs. {{ number_format($bill->{$row[1]}) }}</span>
            </div>
            @endforeach
            <div style="display:flex;justify-content:space-between;font-size:.84rem;margin-bottom:8px;color:#e53935;">
                <span>Discount</span><span>- Rs. {{ number_format($bill->discount) }}</span>
            </div>
            <div style="border-top:2px solid #edf2f7;padding-top:10px;margin-top:10px;">
                <div style="display:flex;justify-content:space-between;font-weight:700;font-size:1rem;">
                    <span>Total</span><span>Rs. {{ number_format($bill->total_amount) }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;font-size:.84rem;margin-top:6px;color:#2e7d32;">
                    <span>Paid</span><span>Rs. {{ number_format($bill->paid_amount) }}</span>
                </div>
                @if($bill->due_amount > 0)
                <div style="display:flex;justify-content:space-between;font-size:.84rem;margin-top:4px;color:#e53935;">
                    <span>Due</span><span>Rs. {{ number_format($bill->due_amount) }}</span>
                </div>
                @endif
            </div>
            <div style="margin-top:12px;text-align:center;">
                @if($bill->payment_status === 'paid')
                    <span class="badge badge-success" style="font-size:.85rem;padding:6px 16px;">✓ PAID</span>
                @elseif($bill->payment_status === 'partial')
                    <span class="badge badge-warning" style="font-size:.85rem;padding:6px 16px;">PARTIAL</span>
                @else
                    <span class="badge badge-danger" style="font-size:.85rem;padding:6px 16px;">UNPAID</span>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection