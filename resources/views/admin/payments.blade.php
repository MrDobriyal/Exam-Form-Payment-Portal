@extends('layouts.app')

@section('content')
<h2>Payments</h2>

<table class="table table-bordered">
    <tr>
        <th>ID</th>
        <th>User</th>
        <th>Amount</th>
        <th>Provider</th>
        <th>Status</th>
    </tr>

@foreach ($payments as $p)
    <tr>
        <td>{{ $p->id }}</td>
        <td>{{ $p->submission->user->name }}</td>
        <td>{{ $p->amount }}</td>
        <td>{{ $p->provider }}</td>
        <td>{{ $p->status }}</td>
    </tr>
@endforeach
</table>

@endsection
