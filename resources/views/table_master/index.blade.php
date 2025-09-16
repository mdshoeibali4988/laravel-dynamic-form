@extends('layouts.app')

@section('content')
<h2>Table Master</h2>
<a href="{{ route('table_master.create') }}" class="btn btn-primary mb-3">+ Create Table</a>

<table class="table table-bordered table-sm">
    <thead>
        <tr>
            <th>ID</th>
            <th>Table Name</th>
            <th>Table Label</th>
            <th>Class</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($tables as $table)
        <tr>
            <td>{{ $table->id }}</td>
            <td>{{ $table->table_name }}</td>
            <td>{{ $table->table_label }}</td>
            <td>{{ $table->table_class }}</td>
            <td>
<a href="{{ route('table_master.index', ['table_id' => $table->id]) }}" class="btn btn-success btn-sm">
    Manage Fields
</a>

                <a href="{{ route('table_master.create_form', $table->id) }}" class="btn btn-primary btn-sm">Create Form</a>
               <a href="{{ route('table_master.index', ['table_id' => $table->id, 'view_records' => 1]) }}" class="btn btn-info btn-sm">
        View Records
    </a>
    
                        <a href="{{ route('table_master.edit', $table->id) }}" class="btn btn-sm btn-primary">Edit</a>
                

     <!-- Delete Button -->
        <form action="{{ route('table_master.destroy', $table->id) }}" method="POST" style="display:inline-block;">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure? This will delete the table and its record!')">
                Delete
            </button>
        </form>

            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@if($selectedTable)
    <h3 class="mt-4">Fields for {{ $selectedTable->table_label }}</h3>
    <a href="{{ route('field_master.create', $selectedTable->id) }}" class="btn btn-primary mb-2">+ Add Field</a>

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
                <td>
        <!-- Delete Button -->
        <form action="{{ route('field_master.destroy', $f->id) }}" method="POST" style="display:inline-block;">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger btn-sm"
                    onclick="return confirm('Are you sure? This will delete the field and its column!')">
                Delete
            </button>
        </form>
    </td>

            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center">No fields found for this table.</td>
            </tr>

            @endforelse
        </tbody>
    </table>
@endif


@if($selectedTable && request()->has('view_records'))
    <h3 class="mt-4">Records for {{ $selectedTable->table_label }}</h3>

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
            <tr id="row-{{ $selectedTable->id }}-{{ $r->id }}">
                @foreach($fields as $f)
                    <td>{{ $r->{$f->field_name} }}</td>
                @endforeach
                <td>
                    <a href="{{ route('dynamic_form.records.edit', ['tableId' => $selectedTable->id, 'id' => $r->id]) }}" class="btn btn-sm btn-primary">Edit</a>
                   <form class="delete-form d-inline" data-table="{{ $selectedTable->id }}" data-id="{{ $r->id }}">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
</form>

                </td>
            </tr>
            @empty
            <tr>
                <td colspan="{{ count($fields)+1 }}" class="text-center">No records found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
@endif


<!-- Records will be loaded here -->
<div id="recordsContainer" class="mt-4"></div>



@section('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).on('click', '.view-records-btn', function() {
    let tableId = $(this).data('table-id');

    $.ajax({
        url: '/dynamic_form/' + tableId + '/records',
        type: 'GET',
        success: function(response) {
            $('#recordsContainer').html(response);
        },
        error: function(xhr) {
            alert("Error loading records: " + xhr.responseText);
        }
    });
});
</script>



$(document).on('click', '.edit-record-btn', function(e){
    e.preventDefault();
    var tableId = $(this).data('table-id');
    var recordId = $(this).data('record-id');

    $.get('/dynamic_form/' + tableId + '/records/' + recordId + '/edit')
        .done(function(res){
            var record = res.record;
            var fields = res.fields;

            var html = '';
            html += '<input type="hidden" name="edit_table_id" id="edit_table_id" value="'+tableId+'">';
            html += '<input type="hidden" name="edit_record_id" id="edit_record_id" value="'+recordId+'">';
            
            fields.forEach(function(f){
                var val = record[f.field_name] || '';
                if(f.field_name === 'id'){
                    html += '<input type="hidden" name="id" value="'+val+'">';
                } else {
                    html += '<div class="mb-2"><label>'+f.field_label+'</label>';
                    html += '<input type="text" class="form-control" name="'+f.field_name+'" value="'+val+'"></div>';
                }
            });

            $('#modalBody').html(html);
            var modalEl = document.getElementById('editModal');
            var bs = new bootstrap.Modal(modalEl);
            bs.show();
        })
        .fail(function(xhr){
            alert('Failed to load record');
        });
});

@endsection
