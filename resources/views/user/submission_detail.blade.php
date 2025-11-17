@extends('layouts.app')

@section('content')
<h2>Submission #{{ $submission->id }}</h2>

<p>Status: <strong>{{ $submission->status }}</strong></p>
<p>Amount: <strong>{{ $submission->amount }}</strong></p>

@if ($submission->status === 'pending_payment')
    <form action="/submissions/{{ $submission->id }}/payments/initiate" method="POST">
        @csrf
        <label class="form-label">Select Payment Method</label>
        <select name="provider" class="form-select mb-3">
            <option value="razorpay">Razorpay</option>
            <option value="stripe">Stripe</option>
        </select>

        <button class="btn btn-success">Pay Now</button>
    </form>
@endif

@if ($submission->status === 'paid')
    <a class="btn btn-primary" href="{{ asset('storage/'.$submission->receipt_path) }}" target="_blank">
        Download Receipt
    </a>
@endif

@endsection
