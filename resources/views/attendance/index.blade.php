@extends('layouts.app')

@section('content')
    <h2 style="font-family: Georgia, serif; margin-top: 0;">Attendance register</h2>

    <form method="GET" style="display: flex; gap: 10px; margin-bottom: 16px;">
        <select name="class_id">
            @foreach ($classes as $class)
                <option value="{{ $class->id }}" @selected($selectedClass && $selectedClass->id === $class->id)>
                    Class {{ $class->label() }}
                </option>
            @endforeach
        </select>
        <input type="date" name="date" value="{{ $date }}">
        <button class="btn" type="submit">Open register</button>
    </form>

    <form method="POST" action="{{ route('attendance.store') }}">
        @csrf
        <input type="hidden" name="date" value="{{ $date }}">
        <div class="card">
            <table>
                <thead><tr><th>Roll</th><th>Student</th><th>Present</th><th>Absent</th><th>Late</th></tr></thead>
                <tbody>
                @foreach ($students as $student)
                    <tr>
                        <td>{{ $student->roll_no }}</td>
                        <td>{{ $student->name }}</td>
                        @foreach (['present', 'absent', 'late'] as $status)
                            <td><input type="radio" name="status[{{ $student->id }}]" value="{{ $status }}"
                                @checked(($marked[$student->id] ?? 'present') === $status)></td>
                        @endforeach
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <button class="btn" type="submit">Save register</button>
    </form>
@endsection
