@extends('layouts.app')

@section('content')
    <h2 style="font-family: Georgia, serif; margin-top: 0;">Students</h2>

    <form method="GET" style="display: flex; gap: 10px; margin-bottom: 16px;">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Search name or guardian">
        <select name="class_id">
            <option value="">All classes</option>
            @foreach ($classes as $class)
                <option value="{{ $class->id }}" @selected(request('class_id') == $class->id)>{{ $class->label() }}</option>
            @endforeach
        </select>
        <button class="btn" type="submit">Search</button>
        <a href="{{ route('students.create') }}" class="btn" style="text-decoration: none;">+ New admission</a>
    </form>

    <div class="card">
        <table>
            <thead><tr><th>Roll</th><th>Student</th><th>Class</th><th>Guardian</th><th>Phone</th><th>Monthly fee</th></tr></thead>
            <tbody>
            @forelse ($students as $student)
                <tr>
                    <td>{{ $student->roll_no }}</td>
                    <td><a href="{{ route('students.show', $student) }}">{{ $student->name }}</a></td>
                    <td>{{ $student->schoolClass->label() }}</td>
                    <td>{{ $student->guardian_name }}</td>
                    <td>{{ $student->guardian_phone }}</td>
                    <td>Rs {{ number_format($student->monthly_fee) }}</td>
                </tr>
            @empty
                <tr><td colspan="6">No student matches that search.</td></tr>
            @endforelse
            </tbody>
        </table>
        {{ $students->links() }}
    </div>
@endsection
