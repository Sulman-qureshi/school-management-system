@extends('layouts.app')

@section('content')
    <h2 style="font-family: Georgia, serif; margin-top: 0;">Fees — {{ $month }}</h2>
    <p>Collected Rs {{ number_format($collected) }} of Rs {{ number_format($due) }} due.
       <a href="{{ route('fees.defaulters', ['month' => $month]) }}">View pending list</a></p>

    <div class="card">
        <table>
            <thead><tr><th>Student</th><th>Class</th><th>Monthly fee</th><th>Paid</th><th>Receive fee</th></tr></thead>
            <tbody>
            @foreach ($students as $student)
                <tr>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->schoolClass->label() }}</td>
                    <td>Rs {{ number_format($student->monthly_fee) }}</td>
                    <td>Rs {{ number_format($student->feePayments->sum('amount')) }}</td>
                    <td>
                        <form method="POST" action="{{ route('fees.pay', $student) }}" style="display: flex; gap: 6px;">
                            @csrf
                            <input type="hidden" name="month" value="{{ $month }}">
                            <input type="number" name="amount" value="{{ $student->monthly_fee }}" min="1" style="width: 90px;">
                            <button class="btn" type="submit">Receive</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
        {{ $students->links() }}
    </div>
@endsection
