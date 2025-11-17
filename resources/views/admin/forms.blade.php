@extends('layouts.app')

@section('content')
<h2>Manage Forms</h2>

<a href="/admin/forms/create" class="btn btn-primary mb-3">Create New Form</a>

<table class="table table-bordered">
    <tr>
        <th>ID</th>
        <th>Title</th>
        <th>Active</th>
        <th>Actions</th>
    </tr>
@foreach ($forms as $form)
    <tr>
        <td>{{ $form->id }}</td>
        <td>{{ $form->title }}</td>
        <td>{{ $form->is_active ? 'Yes' : 'No' }}</td>
        <td>
            <a href="/forms/{{ $form->id }}" class="btn btn-sm btn-info">View</a>
            <!-- <a href="/admin/forms/edit/{{ $form->id }}" class="btn btn-sm btn-warning">Edit</a> -->
            <form action="/admin/forms/delete/{{ $form->id }}" method="POST" class="d-inline">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-danger">Delete</button>
            </form>
        </td>
    </tr>
@endforeach
</table>
@endsection
