@extends('layouts.app')

@section('content')
<h2>Manage Fields for {{ $table->table_name }}</h2>

<!-- Add Field button -->
<a href="{{ route('field_master.create', $table->id) }}" class="btn btn-primary mb-3">+ Add Field</a>

<!-- Fields Table -->
<table class="table table-bordered table-sm">
    <thead>
        <tr>
            <th>ID</th>
            <th>Field Name</th>
            <th>Label</th>
            <th>Datatype</th>
            <th>Function</th>
        </tr>
    </thead>
    <tbody>
        @forelse($fields as $f)
            <tr>
                <td>{{ $f->id }}</td>
                <td>{{ $f->field_name }}</td>
                <td>{{ $f->field_label }}</td>
                <td>{{ $f->datatype }}</td>
                <td>{{ $f->fieldFunction->name ?? 'N/A' }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="5" class="text-center">No fields found for this table.</td>
            </tr>
        @endforelse
    </tbody>
</table>
@endsection
