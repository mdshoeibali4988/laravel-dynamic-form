@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Create Form for Table: {{ $header->display_name ?? $header->table_name }}</h2>

    <!-- Success/Error messages -->
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('dynamic_form.store', $header->id) }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- ================= HEADER FORM ================= -->
        <div class="card mb-4">
            <div class="card-header">
                <h4>{{ $header->display_name ?? 'Header' }}</h4>
            </div>
            <div class="card-body">
                @foreach($headerFields as $f)
                    @php $inputName = 'field_'.$f->id; @endphp
                    <div class="mb-3">
                        <label class="form-label">{{ $f->field_label }}</label>

                        @switch($f->field_function_id)
                            @case(1)
                                <input type="text" name="{{ $inputName }}" class="form-control" value="{{ old($inputName) }}">
                                @break
                            @case(2)
                                <select name="{{ $inputName }}" class="form-select">
                                    <option value="">-- Select --</option>
                                    <option value="Option1" {{ old($inputName) == 'Option1' ? 'selected' : '' }}>Option 1</option>
                                    <option value="Option2" {{ old($inputName) == 'Option2' ? 'selected' : '' }}>Option 2</option>
                                </select>
                                @break
                            @case(3)
                                <input type="text" name="{{ $inputName }}" class="form-control" value="{{ old($inputName) }}" readonly>
                                @break
                            @case(4)
                                <input type="date" name="{{ $inputName }}" class="form-control" value="{{ old($inputName) }}">
                                @break
                            @case(5)
                                <input type="file" name="{{ $inputName }}" class="form-control">
                                @break
                            @case(6)
                                <input type="datetime-local" name="{{ $inputName }}" class="form-control" value="{{ old($inputName) }}">
                                @break
                            @case(7)
                                <input type="number" step="any" name="{{ $inputName }}" class="form-control" value="{{ old($inputName) }}">
                                @break
                            @case(8)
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
            </div>
        </div>

       <!-- CHILD TABLES -->
@foreach($children as $child)
<div class="card mb-4">
    <div class="card-header">
        <h4>{{ $child->display_name ?? $child->table_name }}</h4>
    </div>
    <div class="card-body">
        <table class="table table-bordered" id="childTable-{{ $child->id }}">
            <thead>
                <tr>
                    @foreach($childFields[$child->table_name] as $f)
                        @if(strtolower($f->field_name) !== 'total') <!-- Skip Total field -->
                            <th>{{ $f->field_label }}</th>
                        @endif
                    @endforeach
                    <th>Total</th> <!-- Only UI total column -->
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    @foreach($childFields[$child->table_name] as $f)
                        @if(strtolower($f->field_name) !== 'total') <!-- Skip Total field -->
                            <td>
                                @php
                                    $classes = '';
                                    if(strtolower($f->field_name) == 'qty') $classes = 'qty';
                                    if(strtolower($f->field_name) == 'price') $classes = 'price';
                                @endphp

                                <input type="{{ $f->field_function_id == 7 ? 'number' : 'text' }}" 
                                       step="any" 
                                       name="child[{{ $child->table_name }}][{{ $f->field_name }}][]" 
                                       class="form-control {{ $classes }}">
                            </td>
                        @endif
                    @endforeach
                    <td><input type="number" class="form-control total" readonly></td>
                    <td><button type="button" class="btn btn-danger btn-sm removeRow">Remove</button></td>
                </tr>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="{{ count($childFields[$child->table_name]) }}">Grand Total</td>
                    <td><input type="number" class="form-control grandTotal" readonly></td>
                    <td></td>
                </tr>
            </tfoot>
        </table>
        <button type="button" class="btn btn-secondary btn-sm addRow" data-child="{{ $child->id }}">+ Add Row</button>
    </div>
</div>
@endforeach

<!-- ================= FORM ACTIONS ================= -->
<div class="mb-4">
    <button type="submit" class="btn btn-primary">Save All</button>
    <a href="{{ route('table_master.index') }}" class="btn btn-secondary">Cancel</a>
</div>


<script>
document.addEventListener('DOMContentLoaded', function () {

    function updateGrandTotal(tableId){
        const table = document.querySelector('#childTable-' + tableId);
        const grandTotalInput = table.querySelector('.grandTotal');
        let total = 0;
        table.querySelectorAll('.total').forEach(input => {
            total += parseFloat(input.value) || 0;
        });
        grandTotalInput.value = total;
    }

    // Add Row
    document.querySelectorAll('.addRow').forEach(btn => {
        btn.addEventListener('click', function () {
            let childId = this.dataset.child;
            let tbody = document.querySelector('#childTable-' + childId + ' tbody');
            let firstRow = tbody.querySelector('tr');
            let newRow = firstRow.cloneNode(true);
            newRow.querySelectorAll('input').forEach(input => input.value = '');
            tbody.appendChild(newRow);
            updateGrandTotal(childId);
        });
    });

    // Remove Row
    document.addEventListener('click', function(e) {
        if(e.target.classList.contains('removeRow')){
            const row = e.target.closest('tr');
            const tbody = row.closest('tbody');
            if(tbody.querySelectorAll('tr').length > 1) row.remove();
        }
    });

    // Qty × Price → Total & Grand Total
    document.addEventListener('input', function(e){
        if(e.target.classList.contains('qty') || e.target.classList.contains('price')){
            const row = e.target.closest('tr');
            const qty = parseFloat(row.querySelector('.qty')?.value) || 0;
            const price = parseFloat(row.querySelector('.price')?.value) || 0;
            const totalInput = row.querySelector('.total');
            if(totalInput) totalInput.value = qty * price;

            const table = row.closest('table');
            const grandTotalInput = table.querySelector('.grandTotal');
            let grandTotal = 0;
            table.querySelectorAll('.total').forEach(input => { grandTotal += parseFloat(input.value) || 0; });
            if(grandTotalInput) grandTotalInput.value = grandTotal;
        }
    });

});
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Add Row
    document.querySelectorAll('.addRow').forEach(btn => {
        btn.addEventListener('click', function () {
            let childId = this.dataset.child;
            let table = document.querySelector(`#childTable-${childId} tbody`);
            let firstRow = table.querySelector('tr');
            let newRow = firstRow.cloneNode(true);

            // Clear values
            newRow.querySelectorAll('input, select, textarea').forEach(input => input.value = '');
            table.appendChild(newRow);
            updateGrandTotal(childId);
        });
    });

    // Remove Row
    document.addEventListener('click', function(e) {
        if(e.target.classList.contains('removeRow')) {
            let row = e.target.closest('tr');
            let tbody = row.closest('tbody');
            if(tbody.querySelectorAll('tr').length > 1) {
                row.remove();
            }
        }
    });

    // Qty × Price → Total
    document.addEventListener('input', function(e) {
        if(e.target.classList.contains('qty') || e.target.classList.contains('price')) {
            const row = e.target.closest('tr');
            const qty = parseFloat(row.querySelector('.qty')?.value) || 0;
            const price = parseFloat(row.querySelector('.price')?.value) || 0;
            const totalInput = row.querySelector('.total');
            if(totalInput) totalInput.value = qty * price;

            // Update grand total
            const table = row.closest('table');
            const grandTotalInput = table.querySelector('.grandTotal');
            let grandTotal = 0;
            table.querySelectorAll('.total').forEach(input => { grandTotal += parseFloat(input.value) || 0; });
            if(grandTotalInput) grandTotalInput.value = grandTotal;
        }
    });
});
</script>
@endsection
