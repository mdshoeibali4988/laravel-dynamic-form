@extends('layouts.app')

@section('content')
<div class="container">
    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    @if(session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif

    <h3>{{ $header->display_name ?? $header->table_name }}</h3>

    <form method="POST" action="{{ route('dynamic_form.store', $header->id) }}">
        @csrf

        <ul class="nav nav-tabs" id="tabMenu" role="tablist">
            <li class="nav-item">
                <a class="nav-link active" id="header-tab" data-bs-toggle="tab" href="#tab-header" role="tab">Header</a>
            </li>

            @foreach($children as $child)
                <li class="nav-item">
                    <a class="nav-link" id="child-{{ $child->id }}-tab" data-bs-toggle="tab" href="#tab-child-{{ $child->id }}" role="tab">
                        {{ $child->display_name ?? $child->table_name }}
                    </a>
                </li>
            @endforeach
        </ul>

        <div class="tab-content mt-3">
            <!-- Header tab -->
            <div class="tab-pane fade show active" id="tab-header" role="tabpanel">
                @foreach($headerFields as $hf)
                    <div class="mb-3">
                        <label class="form-label">{{ $hf->field_label ?? $hf->field_name }}</label>
                        <input type="{{ $hf->field_type ?? 'text' }}" name="{{ $hf->field_name }}" class="form-control" value="{{ old($hf->field_name) }}">
                    </div>
                @endforeach
            </div>

            <!-- Child tabs -->
            @foreach($children as $child)
                <div class="tab-pane fade" id="tab-child-{{ $child->id }}" role="tabpanel">
                    <table class="table table-bordered" id="table-{{ $child->id }}">
                        <thead>
                            <tr>
                                @foreach($childFields[$child->table_name] as $cf)
                                    <th>{{ $cf->field_label ?? $cf->field_name }}</th>
                                @endforeach
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- rows will be added by JS -->
                        </tbody>
                    </table>

                    <button type="button" class="btn btn-sm btn-success" onclick="addRow({{ $child->id }}, '{{ $child->table_name }}')">Add Row</button>
                </div>
            @endforeach
        </div>

        <div class="mt-3">
            <button type="submit" class="btn btn-primary">Save</button>
            <a href="{{ url()->previous() }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<script>
    // childFields: object keyed by table_name; each value is an array of field objects {field_name, field_label, field_type}
    const childFields = @json($childFields);

    function addRow(childId, tableName) {
        const fields = childFields[tableName];
        const tbody = document.querySelector('#table-' + childId + ' tbody');
        const tr = document.createElement('tr');

        fields.forEach(function (f) {
            const td = document.createElement('td');
            const input = document.createElement('input');
            input.type = f.field_type ?? 'text';
            // namespaced so values are: tableName[field_name][]
            input.name = `${tableName}[${f.field_name}][]`;
            input.className = 'form-control';
            td.appendChild(input);
            tr.appendChild(td);
        });

        // action column
        const tdAction = document.createElement('td');
        const btnRemove = document.createElement('button');
        btnRemove.type = 'button';
        btnRemove.className = 'btn btn-danger btn-sm';
        btnRemove.innerText = 'Remove';
        btnRemove.onclick = function () { tr.remove(); };
        tdAction.appendChild(btnRemove);
        tr.appendChild(tdAction);

        tbody.appendChild(tr);
    }
</script>
@endsection
