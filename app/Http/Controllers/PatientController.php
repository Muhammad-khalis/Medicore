<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    public function index(Request $request)
    {
        $query = Patient::query();

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%$s%")
                  ->orWhere('email', 'like', "%$s%")
                  ->orWhere('phone', 'like', "%$s%");
            });
        }

        if ($request->filled('blood_group')) {
            $query->where('blood_group', $request->blood_group);
        }

        $patients = $query->latest()->paginate(12);
        return view('patients.index', compact('patients'));
    }

    public function create()
    {
        return view('patients.form');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'              => 'required|string|max:255',
            'email'             => 'nullable|email|unique:patients,email',
            'phone'             => 'required|string|max:20',
            'date_of_birth'     => 'required|date|before:today',
            'gender'            => 'required|in:male,female,other',
            'blood_group'       => 'required|in:A+,A-,B+,B-,O+,O-,AB+,AB-',
            'address'           => 'nullable|string|max:500',
            'emergency_contact' => 'nullable|string|max:255',
            'allergies'         => 'nullable|string|max:500',
            'medical_history'   => 'nullable|string',
        ]);

        Patient::create($data);
        return redirect()->route('patients.index')->with('success', 'Patient registered successfully.');
    }

    public function show(Patient $patient)
    {
        return view('patients.show', compact('patient'));
    }

    public function edit(Patient $patient)
    {
        return view('patients.form', compact('patient'));
    }

    public function update(Request $request, Patient $patient)
    {
        $data = $request->validate([
            'name'              => 'required|string|max:255',
            'email'             => 'nullable|email|unique:patients,email,'.$patient->id,
            'phone'             => 'required|string|max:20',
            'date_of_birth'     => 'required|date|before:today',
            'gender'            => 'required|in:male,female,other',
            'blood_group'       => 'required|in:A+,A-,B+,B-,O+,O-,AB+,AB-',
            'address'           => 'nullable|string|max:500',
            'emergency_contact' => 'nullable|string|max:255',
            'allergies'         => 'nullable|string|max:500',
            'medical_history'   => 'nullable|string',
        ]);

        $patient->update($data);
        return redirect()->route('patients.index')->with('success', 'Patient updated successfully.');
    }

    public function destroy(Patient $patient)
    {
        $patient->delete();
        return redirect()->route('patients.index')->with('success', 'Patient removed.');
    }
}