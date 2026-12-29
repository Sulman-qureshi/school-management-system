<?php

namespace App\Http\Controllers;

use App\Models\SchoolClass;
use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $students = Student::with('schoolClass')
            ->when($request->filled('q'), function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->q . '%')
                    ->orWhere('guardian_name', 'like', '%' . $request->q . '%');
            })
            ->when($request->filled('class_id'), fn ($query) => $query->where('school_class_id', $request->class_id))
            ->orderBy('name')
            ->paginate(25)
            ->withQueryString();

        return view('students.index', [
            'students' => $students,
            'classes' => SchoolClass::orderBy('grade')->orderBy('section')->get(),
        ]);
    }

    public function create()
    {
        return view('students.create', [
            'classes' => SchoolClass::orderBy('grade')->orderBy('section')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'school_class_id' => ['required', 'exists:school_classes,id'],
            'guardian_name' => ['required', 'string', 'max:120'],
            'guardian_phone' => ['required', 'string', 'max:20'],
            'date_of_birth' => ['nullable', 'date'],
            'monthly_fee' => ['required', 'integer', 'min:0'],
        ]);

        $data['admission_date'] = now()->toDateString();
        $data['roll_no'] = $this->nextRollNo($data['school_class_id']);

        Student::create($data);

        return redirect()->route('students.index')
            ->with('status', 'Admission saved.');
    }

    public function show(Student $student)
    {
        $student->load(['schoolClass', 'feePayments', 'attendance']);

        return view('students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        return view('students.edit', [
            'student' => $student,
            'classes' => SchoolClass::orderBy('grade')->orderBy('section')->get(),
        ]);
    }

    public function update(Request $request, Student $student)
    {
        $student->update($request->validate([
            'name' => ['required', 'string', 'max:120'],
            'school_class_id' => ['required', 'exists:school_classes,id'],
            'guardian_name' => ['required', 'string', 'max:120'],
            'guardian_phone' => ['required', 'string', 'max:20'],
            'monthly_fee' => ['required', 'integer', 'min:0'],
        ]));

        return redirect()->route('students.index')
            ->with('status', 'Student record updated.');
    }

    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('students.index')
            ->with('status', 'Student removed.');
    }

    private function nextRollNo(int $classId): int
    {
        return (int) Student::where('school_class_id', $classId)->max('roll_no') + 1;
    }
}
