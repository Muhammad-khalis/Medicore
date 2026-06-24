<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    public function index(Request $request)
    {
        $query = Doctor::query();

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%$s%")
                  ->orWhere('specialization', 'like', "%$s%");
            });
        }

        $doctors = $query->latest()->paginate(10);
        return view('doctors.index', compact('doctors'));
    }

    public function create()
    {
        return view('doctors.form');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'             => 'required|string|max:255',
            'email'            => 'required|email|unique:doctors,email',
            'phone'            => 'required|string|max:20',
            'specialization'   => 'required|string|max:255',
            'qualification'    => 'nullable|string|max:255',
            'experience_years' => 'nullable|integer|min:0|max:60',
            'status'           => 'required|in:active,inactive',
        ]);

        Doctor::create($data);
        return redirect()->route('doctors.index')->with('success', 'Doctor added successfully.');
    }

    public function edit(Doctor $doctor)
    {
        return view('doctors.form', compact('doctor'));
    }

    public function update(Request $request, Doctor $doctor)
    {
        $data = $request->validate([
            'name'             => 'required|string|max:255',
            'email'            => 'required|email|unique:doctors,email,'.$doctor->id,
            'phone'            => 'required|string|max:20',
            'specialization'   => 'required|string|max:255',
            'qualification'    => 'nullable|string|max:255',
            'experience_years' => 'nullable|integer|min:0|max:60',
            'status'           => 'required|in:active,inactive',
        ]);

        $doctor->update($data);
        return redirect()->route('doctors.index')->with('success', 'Doctor updated.');
    }

    public function destroy(Doctor $doctor)
    {
        $doctor->delete();
        return redirect()->route('doctors.index')->with('success', 'Doctor removed.');
    }
}