@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Add Field to Table: {{ $table->table_name }}</h2>

    <form id="addFieldForm">
        @csrf

        <!-- Hidden table_id -->
        <input type="hidden" name="table_id" value="{{ $table->id }}">

        <div class="mb-3">
            <label>Field Name</label>
            <input type="text" name="field_name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Field Label</label>
            <input type="text" name="field_label" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>datatype</label>
            <select name="datatype" class="form-control" required>
                <option value="string">String</option>
                <option value="integer">Integer</option>
                <option value="text">Text</option>
                <option value="date">Date</option>
                <option value="boolean">Boolean</option>

            </select>
        </div>

        <div class="mb-3">
            <label>Field Size</label>
            <input type="number" name="field_size" class="form-control" placeholder="Optional">
        </div>

       <div class="mb-3">
    <label>Field Function</label>
    <select name="field_function_id" class="form-control" required>
        <option value="">-- Select Field Function --</option>
        @foreach($fieldFunctions as $function)
            <option value="{{ $function->id }}">{{ $function->label }}</option>
        @endforeach
    </select>
</div>

    <div class="mb-3">
    <label>Value</label>
    <input type="text" name="field_value" class="form-control" placeholder="Enter value">
</div>



        <button type="submit" class="btn btn-primary">Add Field</button>
    </form>

    <div id="msg" class="mt-3"></div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function(){
    $('#addFieldForm').on('submit', function(e) {
        e.preventDefault();

        $.ajax({
            url: "{{ route('field_master.store') }}",
            method: "POST",
            data: $(this).serialize(),
            success: function(response) {
                $('#msg').html('<div class="alert alert-success">'+ response.message +'</div>');
                setTimeout(function(){
                    window.location.href = "{{ route('table_master.index') }}?table_id=" + response.table_id;
                }, 1500);
            },
            error: function(xhr) {
                let errorMsg = xhr.responseJSON && xhr.responseJSON.message 
                               ? xhr.responseJSON.message 
                               : "Something went wrong";
                $('#msg').html('<div class="alert alert-danger">Error: '+ errorMsg +'</div>');
            }
        });
    });
});
</script>

      
@endsection
