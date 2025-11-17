@extends('layouts.app')

@section('content')
<h2>{{ $form->title }}</h2>
<p>{{ $form->description }}</p>

<form action="/forms/{{ $form->id }}/submissions" method="POST">
    @csrf

    @foreach ($form->fields as $field)
        <div class="mb-3">
            <label class="form-label">{{ $field['label'] }}</label>

            @if ($field['type'] === 'text')
                <input type="text" name="data[{{ $field['name'] }}]" class="form-control">
            @elseif ($field['type'] === 'number')
                <input type="number" name="data[{{ $field['name'] }}]" class="form-control">
            @endif
        </div>
    @endforeach

    @if($form->amount ?? 0 > 0)
        <p ><strong name="amount" type="number">Amount: ₹{{ $form->amount }}</strong></p>
    @endif

    <button class="btn btn-primary">Submit</button>
</form>
@endsection
