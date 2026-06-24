<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Medical Record — {{ $medicalRecord->patient->name }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 13px; color: #333; padding: 30px; }
        .header { display: flex; justify-content: space-between; border-bottom: 2px solid #16a094; padding-bottom: 16px; margin-bottom: 20px; }
        .logo { font-size: 1.4rem; font-weight: 700; color: #0d3b38; }
        .logo span { color: #16a094; }
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 16px; }
        .section { margin-bottom: 16px; }
        .section-title { font-size: 11px; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: .05em; margin-bottom: 6px; border-bottom: 1px solid #eee; padding-bottom: 4px; }
        .vitals { display: grid; grid-template-columns: repeat(4,1fr); gap: 10px; }
        .vital-box { background: #f8fafc; padding: 10px; border-radius: 6px; text-align: center; }
        .vital-val { font-weight: 700; font-size: 1rem; }
        .vital-label { font-size: 10px; color: #94a3b8; }
        .prescription { background: #fff8e1; padding: 12px; border-radius: 6px; white-space: pre-wrap; line-height: 1.8; }
        .diagnosis { background: #f0faf9; padding: 12px; border-radius: 6px; border-left: 3px solid #16a094; }
        .footer { margin-top: 40px; display: flex; justify-content: space-between; font-size: 11px; color: #94a3b8; border-top: 1px solid #eee; padding-top: 10px; }
        @media print { body { padding: 10px; } }
    </style>
</head>
<body>
    <div class="header">
        <div>
            <div class="logo">Medi<span>Core</span> HMS</div>
            <div style="font-size:11px;color:#666;margin-top:4px;">Hospital Management System</div>
        </div>
        <div style="text-align:right;">
            <div style="font-weight:700;">Medical Record</div>
            <div style="font-size:11px;color:#666;">Date: {{ \Carbon\Carbon::parse($medicalRecord->visit_date)->format('F j, Y') }}</div>
            <div style="font-size:11px;color:#666;">Record #{{ $medicalRecord->id }}</div>
        </div>
    </div>

    <div class="grid">
        <div>
            <div class="section-title">Patient Information</div>
            <table width="100%" style="font-size:13px;">
                <tr><td style="color:#666;width:40%;">Name:</td><td><strong>{{ $medicalRecord->patient->name }}</strong></td></tr>
                <tr><td style="color:#666;">Age:</td><td>{{ $medicalRecord->patient->age }} years</td></tr>
                <tr><td style="color:#666;">Gender:</td><td>{{ ucfirst($medicalRecord->patient->gender) }}</td></tr>
                <tr><td style="color:#666;">Blood Group:</td><td>{{ $medicalRecord->patient->blood_group }}</td></tr>
                <tr><td style="color:#666;">Phone:</td><td>{{ $medicalRecord->patient->phone }}</td></tr>
            </table>
        </div>
        <div>
            <div class="section-title">Doctor Information</div>
            <table width="100%" style="font-size:13px;">
                <tr><td style="color:#666;width:40%;">Doctor:</td><td><strong>{{ $medicalRecord->doctor->name }}</strong></td></tr>
                <tr><td style="color:#666;">Specialization:</td><td>{{ $medicalRecord->doctor->specialization }}</td></tr>
                <tr><td style="color:#666;">Qualification:</td><td>{{ $medicalRecord->doctor->qualification }}</td></tr>
            </table>
        </div>
    </div>

    <div class="section">
        <div class="section-title">Vital Signs</div>
        <div class="vitals">
            <div class="vital-box"><div class="vital-val">{{ $medicalRecord->blood_pressure ?? '—' }}</div><div class="vital-label">Blood Pressure</div></div>
            <div class="vital-box"><div class="vital-val">{{ $medicalRecord->temperature ?? '—' }}</div><div class="vital-label">Temperature</div></div>
            <div class="vital-box"><div class="vital-val">{{ $medicalRecord->weight ?? '—' }}</div><div class="vital-label">Weight</div></div>
            <div class="vital-box"><div class="vital-val">{{ $medicalRecord->pulse ?? '—' }}</div><div class="vital-label">Pulse</div></div>
        </div>
    </div>

    @if($medicalRecord->symptoms)
    <div class="section">
        <div class="section-title">Symptoms</div>
        <p>{{ $medicalRecord->symptoms }}</p>
    </div>
    @endif

    <div class="section">
        <div class="section-title">Diagnosis</div>
        <div class="diagnosis">{{ $medicalRecord->diagnosis }}</div>
    </div>

    @if($medicalRecord->prescription)
    <div class="section">
        <div class="section-title">Prescription</div>
        <div class="prescription">{{ $medicalRecord->prescription }}</div>
    </div>
    @endif

    @if($medicalRecord->follow_up === 'yes')
    <div class="section" style="background:#fff3e0;padding:10px;border-radius:6px;">
        <strong>Follow-up Required:</strong> {{ \Carbon\Carbon::parse($medicalRecord->follow_up_date)->format('F j, Y') }}
    </div>
    @endif

    <div class="footer">
        <div>MediCore Hospital Management System</div>
        <div>Printed: {{ now()->format('M d, Y h:i A') }}</div>
        <div style="border-top:1px solid #333;padding-top:4px;margin-top:20px;width:150px;text-align:center;">Doctor's Signature</div>
    </div>

    <script>window.onload = () => window.print();</script>
</body>
</html>