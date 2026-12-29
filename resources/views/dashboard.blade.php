@extends('layouts.app')

@section('content')
    <h2 style="font-family: Georgia, serif; margin-top: 0;">Dashboard</h2>

    <div class="stats">
        <div class="card stat"><span>Students</span><b>{{ number_format($totalStudents) }}</b></div>
        <div class="card stat"><span>Teachers</span><b>{{ $totalTeachers }}</b></div>
        <div class="card stat"><span>Present today</span><b>{{ number_format($presentToday) }}</b></div>
        <div class="card stat"><span>Fee this month</span><b>Rs {{ number_format($feeCollected) }}</b>
            <small>of Rs {{ number_format($feeDue) }} due</small></div>
    </div>

    <div class="card">
        <h3 style="margin-top: 0;">Recent admissions</h3>
        <table>
            <thead><tr><th>Student</th><th>Class</th><th>Guardian</th><th>Admitted</th></tr></thead>
            <tbody>
            @forelse ($recentAdmissions as $student)
                <tr>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->schoolClass->label() }}</td>
                    <td>{{ $student->guardian_name }}</td>
                    <td>{{ $student->admission_date }}</td>
                </tr>
            @empty
                <tr><td colspan="4">No admissions yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
@endsection
