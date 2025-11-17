@extends('layouts.app')

@section('content')
<h2 class="mb-4">Create New Form</h2>

<form action="/admin/forms/create" method="POST">
    @csrf

    <div class="mb-3">
        <label class="form-label">Form Title</label>
        <input type="text" name="title" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control" rows="3"></textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Amount (₹)</label>
        <input type="number" name="amount" class="form-control" required>
    </div>

    <hr>

    <h4>Form Fields</h4>

    <div id="fields"></div>

    <button type="button" class="btn btn-secondary my-3" onclick="addField()">
        + Add Field
    </button>

    <button class="btn btn-primary">Create Form</button>
</form>

<script>
    let fieldIndex = 0;

    function addField() {
        const container = document.getElementById('fields');

        container.insertAdjacentHTML('beforeend', `
            <div class="border p-3 mb-3">
                <div class="mb-2">
                    <label>Field Label</label>
                    <input type="text" name="fields[${fieldIndex}][label]" class="form-control" required>
                </div>

                <div class="mb-2">
                    <label>Field Name</label>
                    <input type="text" name="fields[${fieldIndex}][name]" class="form-control" required>
                </div>

                <div class="mb-2">
                    <label>Type</label>
                    <select name="fields[${fieldIndex}][type]" class="form-select">
                        <option value="text">Text</option>
                        <option value="number">Number</option>
                    </select>
                </div>
            </div>
        `);

        fieldIndex++;
    }
</script>

@endsection
