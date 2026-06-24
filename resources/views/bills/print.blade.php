<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Invoice — {{ $bill->bill_number }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 13px; color: #333; padding: 30px; }
        .header { display: flex; justify-content: space-between; border-bottom: 2px solid #16a094; padding-bottom: 16px; margin-bottom: 20px; }
        .logo { font-size: 1.6rem; font-weight: 700; color: #0d3b38; }
        .logo span { color: #16a094; }
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        .charges-table th { background: #f0faf9; padding: 8px 12px; text-align: left; font-size: 12px; }
        .charges-table td { padding: 8px 12px; border-bottom: 1px solid #eee; }
        .total-row { font-weight: 700; font-size: 1.1rem; background: #f0faf9; }
        .badge { display: inline-block; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 700; }
        .paid { background: #e8f5e9; color: #2e7d32; }
        .unpaid { background: #ffebee; color: #c62828; }
        .partial { background: #fff8e1; color: #e65100; }
        .footer { margin-top: 40px; border-top: 1px solid #eee; padding-top: 16px; display: flex; justify-content: space-between; font-size: 11px; color: #94a3b8; }
        .sign-box { border-top: 1px solid #333; width: 160px; text-align: center; padding-top: 4px; font-size: 11px; }
    </style>
</head>
<body>
    <div class="header">
        <div>
            <div class="logo">Medi<span>Core</span> HMS</div>
            <div style="font-size:11px;color:#666;margin-top:4px;">Hospital Management System</div>
        </div>
        <div style="text-align:right;">
            <div style="font-size:1.2rem;font-weight:700;">INVOICE</div>
            <div style="color:#16a094;font-weight:700;">{{ $bill->bill_number }}</div>
            <div style="font-size:11px;color:#666;">Date: {{ \Carbon\Carbon::parse($bill->bill_date)->format('F j, Y') }}</div>
            <div style="margin-top:6px;">
                <span class="badge {{ $bill->payment_status }}">{{ strtoupper($bill->payment_status) }}</span>
            </div>
        </div>
    </div>

    <div class="grid">
        <div>
            <div style="font-size:11px;font-weight:700;color:#94a3b8;text-transform:uppercase;margin-bottom:8px;">Patient</div>
            <table>
                <tr><td style="color:#666;width:40%;">Name:</td><td><strong>{{ $bill->patient->name }}</strong></td></tr>
                <tr><td style="color:#666;">Age:</td><td>{{ $bill->patient->age }} years</td></tr>
                <tr><td style="color:#666;">Phone:</td><td>{{ $bill->patient->phone }}</td></tr>
                <tr><td style="color:#666;">Blood Group:</td><td>{{ $bill->patient->blood_group }}</td></tr>
            </table>
        </div>
        <div>
            <div style="font-size:11px;font-weight:700;color:#94a3b8;text-transform:uppercase;margin-bottom:8px;">Doctor</div>
            <table>
                <tr><td style="color:#666;width:40%;">Name:</td><td><strong>{{ $bill->doctor->name }}</strong></td></tr>
                <tr><td style="color:#666;">Specialization:</td><td>{{ $bill->doctor->specialization }}</td></tr>
                <tr><td style="color:#666;">Payment:</td><td>{{ ucfirst($bill->payment_method) }}</td></tr>
            </table>
        </div>
    </div>

    <table class="charges-table" style="margin-bottom:20px;">
        <thead>
            <tr><th>Description</th><th style="text-align:right;">Amount</th></tr>
        </thead>
        <tbody>
            <tr><td>Consultation Fee</td><td style="text-align:right;">Rs. {{ number_format($bill->consultation_fee) }}</td></tr>
            <tr><td>Medicine Charges</td><td style="text-align:right;">Rs. {{ number_format($bill->medicine_charges) }}</td></tr>
            <tr><td>Lab Charges</td><td style="text-align:right;">Rs. {{ number_format($bill->lab_charges) }}</td></tr>
            <tr><td>Other Charges</td><td style="text-align:right;">Rs. {{ number_format($bill->other_charges) }}</td></tr>
            <tr><td style="color:#e53935;">Discount</td><td style="text-align:right;color:#e53935;">- Rs. {{ number_format($bill->discount) }}</td></tr>
            <tr class="total-row"><td>TOTAL</td><td style="text-align:right;">Rs. {{ number_format($bill->total_amount) }}</td></tr>
            <tr><td style="color:#2e7d32;">Amount Paid</td><td style="text-align:right;color:#2e7d32;">Rs. {{ number_format($bill->paid_amount) }}</td></tr>
            @if($bill->due_amount > 0)
            <tr><td style="color:#e53935;">Amount Due</td><td style="text-align:right;color:#e53935;">Rs. {{ number_format($bill->due_amount) }}</td></tr>
            @endif
        </tbody>
    </table>

    @if($bill->notes)
    <div style="background:#f8fafc;padding:10px;border-radius:6px;margin-bottom:20px;font-size:12px;">
        <strong>Notes:</strong> {{ $bill->notes }}
    </div>
    @endif

    <div class="footer">
        <div>
            <div>MediCore Hospital Management System</div>
            <div>Printed: {{ now()->format('M d, Y h:i A') }}</div>
        </div>
        <div class="sign-box">Authorized Signature</div>
    </div>

    <script>window.onload = () => window.print();</script>
</body>
</html>