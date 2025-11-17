@extends('layouts.app')

@section('content')
<h2>Available Forms</h2>

<div class="list-group mt-3">
    @foreach ($forms as $form)
        <a href="/forms/{{ $form->id }}" class="list-group-item">
            <strong>{{ $form->title }}</strong>
            <p class="mb-0 text-muted">{{ $form->description }}</p>
            <p>Amount: ${{ number_format($form->amount, 2) }}</p>
            <p>{{ $form->created_at->format('M d, Y') }}</p>
        </a>
    @endforeach
</div>
@endsection
