@extends('layouts.app')

@section('content')
    <h2 style="font-family: Georgia, serif; margin-top: 0;">Teachers</h2>

    <div class="card">
        <table>
            <thead><tr><th>Name</th><th>Subject</th><th>Class teacher of</th><th>Phone</th><th>Joined</th></tr></thead>
            <tbody>
            @foreach ($teachers as $teacher)
                <tr>
                    <td>{{ $teacher->name }}</td>
                    <td>{{ $teacher->subject }}</td>
                    <td>{{ $teacher->schoolClass?->label() ?? '—' }}</td>
                    <td>{{ $teacher->phone }}</td>
                    <td>{{ $teacher->joined_on }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endsection
