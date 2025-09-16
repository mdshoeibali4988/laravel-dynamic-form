@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Table Master</h2>

    <form action="{{ route('table_master.update', $table->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Table Name</label>
            <input type="text" name="table_name" value="{{ old('table_name', $table->table_name) }}" class="form-control">
            @error('table_name') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Display Name</label>
            <input type="text" name="display_name" value="{{ old('display_name', $table->display_name) }}" class="form-control">
            @error('display_name') <small class="text-danger">{{ $message }}</small> @enderror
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


        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('table_master.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
