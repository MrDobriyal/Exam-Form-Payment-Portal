@extends('layouts.app')

@section('content')
<h2>All Submissions</h2>

<table class="table table-bordered">
    <tr>
        <th>ID</th>
        <th>User</th>
        <th>Form</th>
        <th>Amount</th>
        <th>Status</th>
    </tr>

@foreach ($subs as $s)
    <tr>
        <td>{{ $s->id }}</td>
        <td>{{ $s->user->name }}</td>
        <td>{{ $s->form->title }}</td>
        <td>{{ $s->amount }}</td>
        <td>{{ $s->status }}</td>
    </tr>
@endforeach
</table>

@endsection
