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
                            @case(1) {{-- Text --}}
                                <input type="text" name="{{ $inputName }}" class="form-control" value="{{ old($inputName) }}">
                                @break

                           @case(2) {{-- GST Dropdown --}}
                                <select id="gst" name="gst" class="form-control" required>
                                    <option value="">-- Select GST --</option>
                                    <option value="18">18%</option>
                                    <option value="21">21%</option>
                                </select>
                                @break
                            @case(3) {{-- Readonly text --}}
                                <input type="text" name="{{ $inputName }}" class="form-control" value="{{ old($inputName) }}" readonly>
                                @break

                            @case(4) {{-- Date --}}
                                <input type="date" name="{{ $inputName }}" class="form-control" value="{{ old($inputName) }}">
                                @break

                            @case(5) {{-- File --}}
                                <input type="file" name="{{ $inputName }}" class="form-control">
                                @break

                            @case(6) {{-- DateTime --}}
                                <input type="datetime-local" name="{{ $inputName }}" class="form-control" value="{{ old($inputName) }}">
                                @break

                            @case(7) {{-- Number --}}
                                <input type="number" step="any" name="{{ $inputName }}" class="form-control {{ strtolower($f->field_name) }}" value="{{ old($inputName) }}">
                                @break

                            @case(8) {{-- Textarea --}}
                                <textarea name="{{ $inputName }}" class="form-control">{{ old($inputName) }}</textarea>
                                @break

                            @case(10) {{-- Calculation --}}
                                        <input type="number"
                                    name="{{ $inputName }}"
                                    class="form-control header-calc-field {{ $f->field_name }}"
                                    data-formula="{{ $f->field_value }}" {{-- e.g. sum(Total_price) --}}
                                    readonly>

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

        <!-- ================= CHILD TABLES ================= -->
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
                        <th>{{ $f->field_label }}</th>
                    @endforeach
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                <tr>
                   @foreach($childFields[$child->table_name] as $f)
    @php $inputName = 'child['.$child->table_name.']['.$f->field_name.'][]'; @endphp
    <td>
        @switch($f->field_function_id)
            @case(7) {{-- Number fields --}}
                <input type="number" step="any"
                       name="{{ $inputName }}"
                       class="form-control {{ strtolower($f->field_name) }}">
                @break

            @case(10) {{-- Calculation field --}}
               <input type="number" step="any"
                       name="{{ $inputName }}"
                       class="form-control row-calc-field {{ $f->field_name }}"
                       data-formula="{{ $f->field_value }}" {{-- e.g. Qty*Price --}}
                       readonly>
                @break

            @default
                <input type="text"
                       name="{{ $inputName }}"
                       class="form-control">
        @endswitch
    </td>
@endforeach


                    <td>
                        <button type="button" class="btn btn-danger btn-sm removeRow">Remove</button>
                    </td>
                </tr>
            </tbody>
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
    </form>
    <!-- FORM END -->


{{-- Calculation script (delegated events) --}}




<!-- <script>
document.addEventListener('input', function() {
  document.querySelectorAll('.invoice-row').forEach(function(row) {
    let totalField = row.querySelector('.calculation-field');
    let formula = totalField.getAttribute('data-formula'); // e.g. "Qty*price"
    
    // Prepare variables for formula from input classes
    let Qty = parseFloat(row.querySelector('.qty-field')?.value) || 0;
    let price = parseFloat(row.querySelector('.price-field')?.value) || 0;

    try {
      let result = Function('Qty', 'price', `return ${formula}`)(Qty, price);
      totalField.value = result;
    } catch(e) {
      totalField.value = '';
    }
  });
});

</script> -->












<script>
    // document.querySelector("#gst").addEventListener("input", function(e) {
    // call your row + header calculation functions here
// });



document.addEventListener("input", function(e) {
    const row= e.target.closest("tr");






  document.querySelectorAll(".row-calc-field").forEach(function(rowField) {
    const formula = rowField.dataset.formula; // e.g., "sum(total_price)+sum(gst)"
    if (!formula) return;

    let result = formula;
    console.log("Formula:", formula);

const matches = formula.match(/\b[a-zA-Z_]\w*\b/g);

    console.log("Matches:", matches);
        if (matches) {
            matches.forEach(function(variable) {
                let value = 0;
                console.log("Variable:", variable);

                // Try to get value from input in the same row
                const input = row ? row.querySelector(`[name*="[${variable}]"]`) : null;
                if (input) {
                    value = parseFloat(input.value) || 0;
                    console.log(`Value for ${variable} in row:`, value);

                }

                // If variable is GST, try to fetch it from header dropdown
                if (variable.toLowerCase() === "gst") {
                    // const value = parseFloat(document.getElementById("gst").value) || 0;
                     value = parseFloat(document.querySelector("#gst")?.value) || 0;
                     console.log("GST Value:", value);
                    // const gstDropdown = document.querySelector("#gst");
                    // if (gstDropdown) {
                    //     value = parseFloat(gstDropdown.value) || 0;
                    // }
                }
                result = result.replace(new RegExp(variable, "gi"), value);
                console.log("Replaced Result:", result);
     });
        }

                try {
                        rowField.value = eval(result).toFixed(2);
                    } catch (e) {
                        console.error("Invalid formula:", formula);
                        rowField.value = 0;
                    }
                });






    document.querySelectorAll(".header-calc-field").forEach(function(headerField) {
    const formula = headerField.dataset.formula; // e.g., "sum(Total_price)+sum(gst)"
    if (!formula) return;

    let result = formula;

    // Find all sum(field) occurrences
    const sumMatchesArray = Array.from(formula.matchAll(/sum\((\w+)\)/gi));

    sumMatchesArray.forEach(match => {
        const targetField = match[1]; 
        let sum = 0;

        // Sum values of all inputs with this class
        document.querySelectorAll(`.${targetField}`).forEach(function(input) {
            sum += parseFloat(input.value) || 0;
        });

        // Replace all occurrences of sum(field) in the formula
        const regex = new RegExp(`sum\\(${targetField}\\)`, "gi");
        result = result.replace(regex, sum);
    });

    // Evaluate final formula
    try {
        headerField.value = eval(result).toFixed(2);
    } catch (e) {
        console.error("Invalid header formula:", formula, "Result:", result, e);
        headerField.value = 0;
    }
});

});

document.querySelector("#gst").addEventListener("change", function() {
    // Trigger input event to run your existing calculation code
    const event = new Event('input', { bubbles: true });
    this.dispatchEvent(event);
});

</script>









<script>
document.addEventListener('DOMContentLoaded', function() {

    // ================= Add Row =================
    document.querySelectorAll('.addRow').forEach(function(btn) {
        btn.addEventListener('click', function() {
            const childId = this.dataset.child;
            const tbody = document.querySelector('#childTable-' + childId + ' tbody');
            const firstRow = tbody.querySelector('tr');
            const newRow = firstRow.cloneNode(true);

            // Clear all input values in the cloned row
            newRow.querySelectorAll('input').forEach(input => {
                input.value = '';
            });

            tbody.appendChild(newRow);
        });
    });

    // ================= Remove Row =================
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('removeRow')) {
            const row = e.target.closest('tr');
            const tbody = row.closest('tbody');
            if (tbody.querySelectorAll('tr').length > 1) {
                row.remove();
            }
        }
    });
});

</script>
