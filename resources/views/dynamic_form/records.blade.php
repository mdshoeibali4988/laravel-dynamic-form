@extends('layouts.app')

@section('content')

<h4 class="mb-3">Records for: {{ $table->table_label ?? $table->table_name }}</h4>

<table class="table table-bordered table-sm">
    <thead>
        <tr>
            @foreach($fields as $f)
                <th>{{ $f->field_label }}</th>
            @endforeach
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($records as $r)
            <tr>
                @foreach($fields as $f)
                    <td>{{ $r->{$f->field_name} }}</td>
                @endforeach
                <td>
                    {{-- Edit button goes to edit page --}}
                    <a href="{{ route('dynamic_form.records.edit', ['tableId' => $table->id, 'id' => $r->id]) }}"
                       class="btn btn-sm btn-primary">
                        Edit
                    </a>

                    {{-- Delete button with confirmation --}}
                    <form action="{{ route('dynamic_form.records.delete', ['tableId' => $table->id, 'id' => $r->id]) }}"
                          method="POST"
                          style="display:inline-block;"
                          onsubmit="return confirm('Are you sure you want to delete this record?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="{{ count($fields) + 1 }}" class="text-center">No records found.</td>
            </tr>
        @endforelse
    </tbody>
</table>

@endsection
