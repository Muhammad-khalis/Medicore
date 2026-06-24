<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Patient;
use App\Models\Doctor;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Appointment::with(['patient', 'doctor']);

        if ($request->filled('search')) {
            $s = $request->search;
            $query->whereHas('patient', fn($q) => $q->where('name', 'like', "%$s%"))
                  ->orWhereHas('doctor', fn($q) => $q->where('name', 'like', "%$s%"));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('date')) {
            $query->whereDate('appointment_date', $request->date);
        }

        $appointments = $query->latest('appointment_date')->paginate(12);
        return view('appointments.index', compact('appointments'));
    }

    public function create()
    {
        $patients = Patient::orderBy('name')->get();
        $doctors  = Doctor::where('status', 'active')->orderBy('name')->get();
        return view('appointments.form', compact('patients', 'doctors'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'patient_id'       => 'required|exists:patients,id',
            'doctor_id'        => 'required|exists:doctors,id',
            'appointment_date' => 'required|date',
            'reason'           => 'required|string|max:1000',
            'notes'            => 'nullable|string|max:2000',
            'status'           => 'required|in:pending,confirmed,completed,cancelled',
        ]);

        Appointment::create($data);
        return redirect()->route('appointments.index')->with('success', 'Appointment booked.');
    }

    public function edit(Appointment $appointment)
    {
        $patients = Patient::orderBy('name')->get();
        $doctors  = Doctor::where('status', 'active')->orderBy('name')->get();
        return view('appointments.form', compact('appointment', 'patients', 'doctors'));
    }

    public function update(Request $request, Appointment $appointment)
    {
        $data = $request->validate([
            'patient_id'       => 'required|exists:patients,id',
            'doctor_id'        => 'required|exists:doctors,id',
            'appointment_date' => 'required|date',
            'reason'           => 'required|string|max:1000',
            'notes'            => 'nullable|string|max:2000',
            'status'           => 'required|in:pending,confirmed,completed,cancelled',
        ]);

        $appointment->update($data);
        return redirect()->route('appointments.index')->with('success', 'Appointment updated.');
    }

    public function complete(Appointment $appointment)
    {
        $appointment->update(['status' => 'completed']);
        return back()->with('success', 'Marked as completed.');
    }

    public function destroy(Appointment $appointment)
    {
        $appointment->delete();
        return redirect()->route('appointments.index')->with('success', 'Appointment removed.');
    }
}