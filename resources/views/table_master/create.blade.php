@extends('layouts.app')

@section('content')
    <h2>Create Table</h2>
    <form method="POST" action="{{ route('table_master.store') }}">
        @csrf
        <div class="mb-3">
            <label>Table Name</label>
            <input type="text" name="table_name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Table Label</label>
            <input type="text" name="table_label" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Class</label>
            <select name="table_class" class="form-control" required>
                <option value="class1">Class1</option>
                <option value="class2">Class2</option>
                <option value="class3">Class3</option>
            </select>
        </div>
        <div class="mb-3">
    <label class="form-label">Parent Table</label>
    <select name="parent_id" class="form-select">
        <option value="">-- No Parent (Header Table) --</option>
        @foreach($allTables as $t)
            <option value="{{ $t->id }}" {{ old('parent_id', $table->parent_id ?? '') == $t->id ? 'selected' : '' }}>
                {{ $t->display_name ?? $t->table_name }}
            </option>
        @endforeach
    </select>
    @error('parent_id') <small class="text-danger">{{ $message }}</small> @enderror
</div>

        <button type="submit" class="btn btn-success">Create</button>
    </form>
@endsection
