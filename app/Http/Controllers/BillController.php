<?php

namespace App\Http\Controllers;

use App\Models\Bill;
use App\Models\Patient;
use App\Models\Doctor;
use App\Models\Appointment;
use Illuminate\Http\Request;

class BillController extends Controller
{
    public function index(Request $request)
    {
        $query = Bill::with(['patient', 'doctor']);

        if ($request->filled('search')) {
            $s = $request->search;
            $query->whereHas('patient', fn($q) => $q->where('name', 'like', "%$s%"))
                  ->orWhere('bill_number', 'like', "%$s%");
        }

        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        $bills = $query->latest()->paginate(12);

        $total_revenue  = Bill::where('payment_status', 'paid')->sum('total_amount');
        $total_unpaid   = Bill::where('payment_status', 'unpaid')->sum('total_amount');
       $total_partial  = Bill::where('payment_status', 'partial')->selectRaw('SUM(total_amount - paid_amount) as due')->value('due') ?? 0;

        return view('bills.index', compact('bills', 'total_revenue', 'total_unpaid', 'total_partial'));
    }

    public function create()
    {
        $patients     = Patient::orderBy('name')->get();
        $doctors      = Doctor::where('status', 'active')->orderBy('name')->get();
        $appointments = Appointment::with('patient')->orderBy('appointment_date', 'desc')->get();
        $bill_number  = 'BILL-' . date('Ymd') . '-' . str_pad(Bill::count() + 1, 4, '0', STR_PAD_LEFT);
        return view('bills.form', compact('patients', 'doctors', 'appointments', 'bill_number'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'patient_id'       => 'required|exists:patients,id',
            'doctor_id'        => 'required|exists:doctors,id',
            'appointment_id'   => 'nullable|exists:appointments,id',
            'bill_number'      => 'required|unique:bills,bill_number',
            'bill_date'        => 'required|date',
            'consultation_fee' => 'nullable|numeric|min:0',
            'medicine_charges' => 'nullable|numeric|min:0',
            'lab_charges'      => 'nullable|numeric|min:0',
            'other_charges'    => 'nullable|numeric|min:0',
            'discount'         => 'nullable|numeric|min:0',
            'paid_amount'      => 'nullable|numeric|min:0',
            'payment_method'   => 'required|in:cash,card,online,insurance',
            'notes'            => 'nullable|string',
        ]);

        $total = ($data['consultation_fee'] ?? 0)
               + ($data['medicine_charges'] ?? 0)
               + ($data['lab_charges'] ?? 0)
               + ($data['other_charges'] ?? 0)
               - ($data['discount'] ?? 0);

        $paid = $data['paid_amount'] ?? 0;

        $data['total_amount']   = $total;
        $data['payment_status'] = $paid >= $total ? 'paid' : ($paid > 0 ? 'partial' : 'unpaid');

        Bill::create($data);

        return redirect()->route('bills.index')->with('success', 'Bill generated successfully.');
    }

    public function show(Bill $bill)
    {
        return view('bills.show', compact('bill'));
    }

    public function edit(Bill $bill)
    {
        $patients     = Patient::orderBy('name')->get();
        $doctors      = Doctor::where('status', 'active')->orderBy('name')->get();
        $appointments = Appointment::with('patient')->orderBy('appointment_date', 'desc')->get();
        $bill_number  = $bill->bill_number;
        return view('bills.form', compact('bill', 'patients', 'doctors', 'appointments', 'bill_number'));
    }

    public function update(Request $request, Bill $bill)
    {
        $data = $request->validate([
            'patient_id'       => 'required|exists:patients,id',
            'doctor_id'        => 'required|exists:doctors,id',
            'appointment_id'   => 'nullable|exists:appointments,id',
            'bill_date'        => 'required|date',
            'consultation_fee' => 'nullable|numeric|min:0',
            'medicine_charges' => 'nullable|numeric|min:0',
            'lab_charges'      => 'nullable|numeric|min:0',
            'other_charges'    => 'nullable|numeric|min:0',
            'discount'         => 'nullable|numeric|min:0',
            'paid_amount'      => 'nullable|numeric|min:0',
            'payment_method'   => 'required|in:cash,card,online,insurance',
            'notes'            => 'nullable|string',
        ]);

        $total = ($data['consultation_fee'] ?? 0)
               + ($data['medicine_charges'] ?? 0)
               + ($data['lab_charges'] ?? 0)
               + ($data['other_charges'] ?? 0)
               - ($data['discount'] ?? 0);

        $paid = $data['paid_amount'] ?? 0;

        $data['total_amount']   = $total;
        $data['payment_status'] = $paid >= $total ? 'paid' : ($paid > 0 ? 'partial' : 'unpaid');

        $bill->update($data);

        return redirect()->route('bills.index')->with('success', 'Bill updated successfully.');
    }

    public function destroy(Bill $bill)
    {
        $bill->delete();
        return redirect()->route('bills.index')->with('success', 'Bill deleted.');
    }

    public function print(Bill $bill)
    {
        return view('bills.print', compact('bill'));
    }
}