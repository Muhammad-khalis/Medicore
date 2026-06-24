<?php

namespace App\Http\Controllers;

use App\Models\MedicalRecord;
use App\Models\Patient;
use App\Models\Doctor;
use App\Models\Appointment;
use Illuminate\Http\Request;

class MedicalRecordController extends Controller
{
    public function index(Request $request)
    {
        $query = MedicalRecord::with(['patient', 'doctor']);

        if ($request->filled('search')) {
            $s = $request->search;
            $query->whereHas('patient', fn($q) => $q->where('name', 'like', "%$s%"));
        }

        $records = $query->latest()->paginate(12);
        return view('medical_records.index', compact('records'));
    }

    public function create(Request $request)
    {
        $patients = Patient::orderBy('name')->get();
        $doctors  = Doctor::where('status', 'active')->orderBy('name')->get();
        $appointments = Appointment::with('patient')
            ->where('status', 'confirmed')
            ->orWhere('status', 'pending')
            ->orderBy('appointment_date')
            ->get();
        $selected_patient = $request->patient_id;
        return view('medical_records.form', compact('patients', 'doctors', 'appointments', 'selected_patient'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'patient_id'     => 'required|exists:patients,id',
            'doctor_id'      => 'required|exists:doctors,id',
            'appointment_id' => 'nullable|exists:appointments,id',
            'visit_date'     => 'required|date',
            'diagnosis'      => 'required|string',
            'prescription'   => 'nullable|string',
            'symptoms'       => 'nullable|string',
            'blood_pressure' => 'nullable|string|max:20',
            'temperature'    => 'nullable|string|max:10',
            'weight'         => 'nullable|string|max:10',
            'pulse'          => 'nullable|string|max:10',
            'notes'          => 'nullable|string',
            'follow_up'      => 'required|in:yes,no',
            'follow_up_date' => 'nullable|date|required_if:follow_up,yes',
        ]);

        MedicalRecord::create($data);

        // Mark appointment as completed
        if (!empty($data['appointment_id'])) {
            Appointment::find($data['appointment_id'])->update(['status' => 'completed']);
        }

        return redirect()->route('medical-records.index')
            ->with('success', 'Medical record saved successfully.');
    }

    public function show(MedicalRecord $medicalRecord)
    {
        return view('medical_records.show', compact('medicalRecord'));
    }

    public function edit(MedicalRecord $medicalRecord)
    {
        $patients = Patient::orderBy('name')->get();
        $doctors  = Doctor::where('status', 'active')->orderBy('name')->get();
        $appointments = Appointment::orderBy('appointment_date')->get();
        return view('medical_records.form', compact('medicalRecord', 'patients', 'doctors', 'appointments'));
    }

    public function update(Request $request, MedicalRecord $medicalRecord)
    {
        $data = $request->validate([
            'patient_id'     => 'required|exists:patients,id',
            'doctor_id'      => 'required|exists:doctors,id',
            'appointment_id' => 'nullable|exists:appointments,id',
            'visit_date'     => 'required|date',
            'diagnosis'      => 'required|string',
            'prescription'   => 'nullable|string',
            'symptoms'       => 'nullable|string',
            'blood_pressure' => 'nullable|string|max:20',
            'temperature'    => 'nullable|string|max:10',
            'weight'         => 'nullable|string|max:10',
            'pulse'          => 'nullable|string|max:10',
            'notes'          => 'nullable|string',
            'follow_up'      => 'required|in:yes,no',
            'follow_up_date' => 'nullable|date',
        ]);

        $medicalRecord->update($data);
        return redirect()->route('medical-records.index')
            ->with('success', 'Record updated successfully.');
    }

    public function destroy(MedicalRecord $medicalRecord)
    {
        $medicalRecord->delete();
        return redirect()->route('medical-records.index')
            ->with('success', 'Record deleted.');
    }

    public function print(MedicalRecord $medicalRecord)
    {
        return view('medical_records.print', compact('medicalRecord'));
    }
}