@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Edit Record - {{ $table->table_label ?? $table->table_name }}</h3>

    <form action="{{ route('dynamic_form.records.update', ['tableId' => $table->id, 'id' => $record->id]) }}" 
          method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        @foreach($fields as $f)
            <div class="mb-3">
                <label class="form-label">{{ $f ->field_label }}</label>

                {{-- File upload if string field name matches photo/image/file/document --}}
                @if($f->datatype === 'string' && in_array(strtolower($f->field_name), ['photo','image','file','document']))
                    <input type="file" name="{{ $f->field_name }}" class="form-control">

                    @if(!empty($record->{$f->field_name}))
                    <p class="mt-2">
                        Current File: 
                        <a href="{{ asset('storage/' . $record->{$f->field_name}) }}" target="_blank" download>
                            Download
                        </a>
                    </p>
@endif


                {{-- Normal string input --}}
                @elseif($f->datatype === 'string')
                    <input type="text" name="{{ $f->field_name }}" 
                           value="{{ $record->{$f->field_name} }}" 
                           class="form-control">

                {{-- Integer --}}
                @elseif($f->datatype === 'integer')
                    <input type="number" name="{{ $f->field_name }}" 
                           value="{{ $record->{$f->field_name} }}" 
                           class="form-control">

                {{-- Date --}}
                @elseif($f->datatype === 'date')
                    <input type="date" name="{{ $f->field_name }}" 
                           value="{{ $record->{$f->field_name} }}" 
                           class="form-control">

                {{-- Fallback --}}
                @else
                    <input type="text" name="{{ $f->field_name }}" 
                           value="{{ $record->{$f->field_name} }}" 
                           class="form-control">
                @endif
            </div>
        @endforeach

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('table_master.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
