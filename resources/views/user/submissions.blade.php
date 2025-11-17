@extends('layouts.app')

@section('content')
<h2 class="mb-4">My Submissions</h2>

@if ($submissions->count() == 0)
    <p>No submissions yet.</p>
@else
    <table class="table table-bordered">
        <tr>
            <th>ID</th>
            <th>Form</th>
            <th>Status</th>
            <th>Amount</th>
            <th>View</th>
        </tr>

        @foreach ($submissions as $s)
            <tr>
                <td>{{ $s->id }}</td>
                <td>{{ $s->form->title }}</td>
                <td>{{ $s->status }}</td>
                <td>₹{{ $s->amount }}</td>
                <td>
                    <a href="/submissions/{{ $s->id }}" class="btn btn-sm btn-primary">
                        View
                    </a>
                </td>
            </tr>
        @endforeach
    </table>
@endif
@endsection
