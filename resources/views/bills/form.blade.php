@extends('layouts.app')
@section('title', isset($bill) ? 'Edit Bill' : 'New Bill')
@section('topbar-title', 'Billing')

@section('content')
@php $b = $bill ?? null; @endphp

<div class="page-header">
    <div>
        <h1>{{ $b ? 'Edit Bill' : 'New Bill' }}</h1>
        <p>{{ $b ? 'Update bill details.' : 'Generate a new patient bill.' }}</p>
    </div>
    <a href="{{ route('bills.index') }}" class="btn btn-outline"><i class="fa-solid fa-arrow-left"></i> Back</a>
</div>

<form method="POST" action="{{ $b ? route('bills.update', $b) : route('bills.store') }}">
    @csrf
    @if($b) @method('PUT') @endif

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:18px;margin-bottom:18px;">
        <div class="card">
            <div class="card-header"><span class="card-title">Bill Information</span></div>
            <div class="card-body">
                <div class="form-group">
                    <label class="form-label">Bill Number</label>
                    <input type="text" name="bill_number" class="form-control"
                           value="{{ old('bill_number', $b?->bill_number ?? $bill_number) }}" readonly
                           style="background:#f8fafc;font-weight:600;color:#16a094;">
                </div>
                <div class="form-group">
                    <label class="form-label">Patient <span style="color:#e53935;">*</span></label>
                    <select name="patient_id" class="form-control @error('patient_id') is-invalid @enderror" required>
                        <option value="">Select patient</option>
                        @foreach($patients as $p)
                            <option value="{{ $p->id }}" {{ old('patient_id', $b?->patient_id)==$p->id?'selected':'' }}>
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
                            <option value="{{ $d->id }}" {{ old('doctor_id', $b?->doctor_id)==$d->id?'selected':'' }}>
                                {{ $d->name }} — {{ $d->specialization }}
                            </option>
                        @endforeach
                    </select>
                    @error('doctor_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Bill Date <span style="color:#e53935;">*</span></label>
                    <input type="date" name="bill_date" class="form-control"
                           value="{{ old('bill_date', $b?->bill_date ?? date('Y-m-d')) }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Payment Method</label>
                    <select name="payment_method" class="form-control">
                        @foreach(['cash'=>'Cash','card'=>'Card','online'=>'Online','insurance'=>'Insurance'] as $val=>$label)
                            <option value="{{ $val }}" {{ old('payment_method', $b?->payment_method ?? 'cash')==$val?'selected':'' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><span class="card-title">Charges</span></div>
            <div class="card-body">
                <div class="form-group">
                    <label class="form-label">Consultation Fee (Rs.)</label>
                    <input type="number" name="consultation_fee" id="consultation_fee" class="form-control charge-input"
                           value="{{ old('consultation_fee', $b?->consultation_fee ?? 0) }}" min="0" step="0.01">
                </div>
                <div class="form-group">
                    <label class="form-label">Medicine Charges (Rs.)</label>
                    <input type="number" name="medicine_charges" id="medicine_charges" class="form-control charge-input"
                           value="{{ old('medicine_charges', $b?->medicine_charges ?? 0) }}" min="0" step="0.01">
                </div>
                <div class="form-group">
                    <label class="form-label">Lab Charges (Rs.)</label>
                    <input type="number" name="lab_charges" id="lab_charges" class="form-control charge-input"
                           value="{{ old('lab_charges', $b?->lab_charges ?? 0) }}" min="0" step="0.01">
                </div>
                <div class="form-group">
                    <label class="form-label">Other Charges (Rs.)</label>
                    <input type="number" name="other_charges" id="other_charges" class="form-control charge-input"
                           value="{{ old('other_charges', $b?->other_charges ?? 0) }}" min="0" step="0.01">
                </div>
                <div class="form-group">
                    <label class="form-label">Discount (Rs.)</label>
                    <input type="number" name="discount" id="discount" class="form-control charge-input"
                           value="{{ old('discount', $b?->discount ?? 0) }}" min="0" step="0.01">
                </div>
                <div style="background:#f0faf9;padding:14px;border-radius:8px;border:1.5px solid #16a094;">
                    <div style="display:flex;justify-content:space-between;font-size:.85rem;margin-bottom:6px;">
                        <span>Subtotal:</span><span id="subtotal">Rs. 0</span>
                    </div>
                    <div style="display:flex;justify-content:space-between;font-weight:700;font-size:1rem;color:#0d3b38;">
                        <span>Total Amount:</span><span id="totalDisplay">Rs. 0</span>
                    </div>
                </div>
                <div class="form-group" style="margin-top:14px;">
                    <label class="form-label">Paid Amount (Rs.)</label>
                    <input type="number" name="paid_amount" id="paid_amount" class="form-control"
                           value="{{ old('paid_amount', $b?->paid_amount ?? 0) }}" min="0" step="0.01">
                </div>
                <div class="form-group">
                    <label class="form-label">Notes</label>
                    <textarea name="notes" class="form-control" rows="2"
                              placeholder="Any additional notes...">{{ old('notes', $b?->notes ?? '') }}</textarea>
                </div>
            </div>
        </div>
    </div>

    <div style="display:flex;gap:12px;justify-content:flex-end;">
        <a href="{{ route('bills.index') }}" class="btn btn-outline">Cancel</a>
        <button type="submit" class="btn btn-primary">
            <i class="fa-solid fa-floppy-disk"></i>
            {{ $b ? 'Update Bill' : 'Generate Bill' }}
        </button>
    </div>
</form>

@push('scripts')
<script>
function calculateTotal() {
    const c = parseFloat(document.getElementById('consultation_fee').value) || 0;
    const m = parseFloat(document.getElementById('medicine_charges').value) || 0;
    const l = parseFloat(document.getElementById('lab_charges').value) || 0;
    const o = parseFloat(document.getElementById('other_charges').value) || 0;
    const d = parseFloat(document.getElementById('discount').value) || 0;
    const subtotal = c + m + l + o;
    const total = subtotal - d;
    document.getElementById('subtotal').textContent = 'Rs. ' + subtotal.toFixed(0);
    document.getElementById('totalDisplay').textContent = 'Rs. ' + total.toFixed(0);
}
document.querySelectorAll('.charge-input').forEach(el => el.addEventListener('input', calculateTotal));
calculateTotal();
</script>
@endpush
@endsection