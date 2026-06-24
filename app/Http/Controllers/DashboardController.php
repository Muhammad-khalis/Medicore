<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Doctor;
use App\Models\Appointment;

class DashboardController extends Controller
{
    public function index()
    {
        $today = now()->toDateString();

        $stats = [
            'total_patients'         => Patient::count(),
            'total_doctors'          => Doctor::where('status', 'active')->count(),
            'today_appointments'     => Appointment::whereDate('appointment_date', $today)->count(),
            'pending_appointments'   => Appointment::where('status', 'pending')->count(),
            'completed_appointments' => Appointment::whereDate('appointment_date', $today)->where('status', 'completed')->count(),
            'cancelled_appointments' => Appointment::whereDate('appointment_date', $today)->where('status', 'cancelled')->count(),
            'new_patients_month'     => Patient::whereMonth('created_at', now()->month)->count(),
        ];

        $chart_labels = [];
        $chart_data   = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $chart_labels[] = $date->format('M Y');
            $chart_data[]   = Appointment::whereYear('appointment_date', $date->year)
                                         ->whereMonth('appointment_date', $date->month)
                                         ->count();
        }

        $recent_appointments = Appointment::with(['patient', 'doctor'])
            ->whereDate('appointment_date', $today)
            ->latest()
            ->take(5)
            ->get();

        $recent_patients = Patient::latest()->take(5)->get();

        return view('dashboard.index', compact(
            'stats', 'chart_labels', 'chart_data',
            'recent_appointments', 'recent_patients'
        ));
    }
}