<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    public function index()
    {
        return view('teachers.index', [
            'teachers' => Teacher::with('schoolClass')->orderBy('name')->get(),
        ]);
    }

    public function create()
    {
        return view('teachers.create');
    }

    public function store(Request $request)
    {
        Teacher::create($request->validate([
            'name' => ['required', 'string', 'max:120'],
            'subject' => ['required', 'string', 'max:80'],
            'phone' => ['required', 'string', 'max:20'],
            'joined_on' => ['required', 'date'],
        ]));

        return redirect()->route('teachers.index')
            ->with('status', 'Teacher added.');
    }

    public function edit(Teacher $teacher)
    {
        return view('teachers.edit', compact('teacher'));
    }

    public function update(Request $request, Teacher $teacher)
    {
        $teacher->update($request->validate([
            'name' => ['required', 'string', 'max:120'],
            'subject' => ['required', 'string', 'max:80'],
            'phone' => ['required', 'string', 'max:20'],
        ]));

        return redirect()->route('teachers.index')
            ->with('status', 'Teacher record updated.');
    }

    public function destroy(Teacher $teacher)
    {
        $teacher->delete();

        return redirect()->route('teachers.index')
            ->with('status', 'Teacher removed.');
    }
}
