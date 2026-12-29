<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\FeePayment;
use App\Models\Student;
use App\Models\Teacher;

class DashboardController extends Controller
{
    public function index()
    {
        $today = now()->toDateString();
        $month = now()->format('Y-m');

        $presentToday = Attendance::whereDate('date', $today)
            ->whereIn('status', ['present', 'late'])
            ->count();

        $feeDue = Student::sum('monthly_fee');
        $feeCollected = FeePayment::where('month', $month)->sum('amount');

        return view('dashboard', [
            'totalStudents' => Student::count(),
            'totalTeachers' => Teacher::count(),
            'presentToday' => $presentToday,
            'feeDue' => $feeDue,
            'feeCollected' => $feeCollected,
            'recentAdmissions' => Student::with('schoolClass')
                ->latest('admission_date')
                ->take(6)
                ->get(),
        ]);
    }
}
