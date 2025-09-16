@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Create Form for Table: {{ $table->table_name }}</h2>

    <!-- Success message -->
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- Validation errors -->
    @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('dynamic_form.store', $table->id) }}" method="POST" enctype="multipart/form-data">
        @csrf

        @foreach($fields as $field)
            @php
                $inputName = 'field_'.$field->id; // use field ID as input name
            @endphp

            <div class="mb-3">
                <label class="form-label">{{ $field->field_label }}</label>

                @switch($field->field_function_id)
                    @case(1) {{-- Text --}}
                        <input type="text" name="{{ $inputName }}" class="form-control" value="{{ old($inputName) }}">
                        @break

                    @case(2) {{-- Select --}}
                        <select name="{{ $inputName }}" class="form-select">
                            <option value="">-- Select --</option>
                            <option value="Option1" {{ old($inputName) == 'Option1' ? 'selected' : '' }}>Option 1</option>
                            <option value="Option2" {{ old($inputName) == 'Option2' ? 'selected' : '' }}>Option 2</option>
                        </select>
                        @break

                    @case(3) {{-- Key (readonly) --}}
                        <input type="text" name="{{ $inputName }}" class="form-control" value="{{ old($inputName) }}" readonly>
                        @break

                    @case(4) {{-- Calendar (date) --}}
                        <input type="date" name="{{ $inputName }}" class="form-control" value="{{ old($inputName) }}">
                        @break

                    @case(5) {{-- File Upload --}}
                        <input type="file" name="{{ $inputName }}" class="form-control">
                        @break

                    @case(6) {{-- DateTime --}}
                        <input type="datetime-local" name="{{ $inputName }}" class="form-control" value="{{ old($inputName) }}">
                        @break

                    @case(7) {{-- Number / Calculation --}}
                        <input type="number" step="any" name="{{ $inputName }}" class="form-control" value="{{ old($inputName) }}">
                        @break

                    @case(8) {{-- Textarea --}}
                        <textarea name="{{ $inputName }}" class="form-control">{{ old($inputName) }}</textarea>
                        @break

                    @default
                        <input type="text" name="{{ $inputName }}" class="form-control" value="{{ old($inputName) }}">
                @endswitch

                @error($inputName)
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
        @endforeach

        <button type="submit" class="btn btn-primary">Submit</button>
    </form>
</div>
@endsection
