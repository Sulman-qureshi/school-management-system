<?php

namespace App\Http\Controllers;

use App\Models\FeePayment;
use App\Models\Student;
use Illuminate\Http\Request;

class FeeController extends Controller
{
    public function index(Request $request)
    {
        $month = $request->get('month', now()->format('Y-m'));

        $students = Student::with(['schoolClass', 'feePayments' => fn ($q) => $q->where('month', $month)])
            ->orderBy('name')
            ->paginate(25)
            ->withQueryString();

        return view('fees.index', [
            'students' => $students,
            'month' => $month,
            'collected' => FeePayment::where('month', $month)->sum('amount'),
            'due' => Student::sum('monthly_fee'),
        ]);
    }

    public function pay(Request $request, Student $student)
    {
        $data = $request->validate([
            'amount' => ['required', 'integer', 'min:1'],
            'month' => ['required', 'date_format:Y-m'],
        ]);

        $student->feePayments()->create([
            'amount' => $data['amount'],
            'month' => $data['month'],
            'paid_on' => now()->toDateString(),
        ]);

        return back()->with('status', 'Fee received from ' . $student->name . '.');
    }

    public function defaulters(Request $request)
    {
        $month = $request->get('month', now()->format('Y-m'));

        $defaulters = Student::with('schoolClass')
            ->whereDoesntHave('feePayments', fn ($q) => $q->where('month', $month))
            ->orderBy('name')
            ->get();

        return view('fees.defaulters', compact('defaulters', 'month'));
    }
}
