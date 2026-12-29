<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\SchoolClass;
use App\Models\Student;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $class = SchoolClass::find($request->get('class_id'))
            ?? SchoolClass::orderBy('grade')->first();

        $date = $request->get('date', now()->toDateString());

        $students = $class
            ? Student::where('school_class_id', $class->id)->orderBy('roll_no')->get()
            : collect();

        $marked = Attendance::whereDate('date', $date)
            ->whereIn('student_id', $students->pluck('id'))
            ->pluck('status', 'student_id');

        return view('attendance.index', [
            'classes' => SchoolClass::orderBy('grade')->orderBy('section')->get(),
            'selectedClass' => $class,
            'students' => $students,
            'marked' => $marked,
            'date' => $date,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'date' => ['required', 'date'],
            'status' => ['required', 'array'],
            'status.*' => ['in:present,absent,late'],
        ]);

        foreach ($data['status'] as $studentId => $status) {
            Attendance::updateOrCreate(
                ['student_id' => $studentId, 'date' => $data['date']],
                ['status' => $status]
            );
        }

        return back()->with('status', 'Register saved for ' . $data['date'] . '.');
    }
}
