<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\TableMaster;
use App\Models\FieldMaster;
use Illuminate\Support\Facades\Log;


class DynamicFormController extends Controller
{







public function viewRecords($tableId)
{
    $table = TableMaster::findOrFail($tableId);

    // Get FieldMaster info (labels, field names)
    $fields = FieldMaster::where('table_id', $tableId)->get();

    // Get records from dynamic table
    $records = DB::table($table->table_name)->get();

    return view('dynamic_form.records', compact('table', 'fields', 'records'));
}



    /**
     * Fetch a record for editing (AJAX returns JSON)
     */
   

public function edit($tableId, $id)
{
    $table = TableMaster::findOrFail($tableId);
    $record = DB::table($table->table_name)->find($id);
    $fields = FieldMaster::where('table_id', $tableId)->get();
    // $fields = FieldMaster::where('table_id', $table->id)->get();


    return view('dynamic_form.edit_record', compact('table', 'record', 'fields'));
}

// Delete record
public function destroy($tableId, $id)
{
    $table = TableMaster::findOrFail($tableId);

    DB::table($table->table_name)->where('id', $id)->delete();

    return redirect()
        ->route('dynamic_form.records', $tableId)
        ->with('success', 'Record deleted successfully!');
}



    /**
     * Update record
     */public function update(Request $request, $tableId, $id)
{
    $table = TableMaster::findOrFail($tableId);
    $fields = FieldMaster::where('table_id', $tableId)->get();

    $data = [];
    foreach ($fields as $f) {
        if ($f->datatype === 'string' && $request->hasFile($f->field_name)) {
            $path = $request->file($f->field_name)->store('uploads', 'public');
            $data[$f->field_name] = 'storage/' . $path;
        } else {
            $data[$f->field_name] = $request->input($f->field_name);
        }
    }

    DB::table($table->table_name)->where('id', $id)->update($data);

    return redirect()
        ->route('dynamic_form.records', ['tableId' => $tableId])

        ->with([
            'success' => 'Record updated successfully!',
            'fields' => $fields // ✅ ensures fields are available
        ]);


}



    /**
     * Delete record
     */
   
    
    // Show form for a table
   



public function showForm($tableId)
{
    // Parent table (header)
    $header = TableMaster::findOrFail($tableId);

    // Header fields
    $headerFields = FieldMaster::where('table_id', $header->id)->get();

    // Get child tables (those where parent_id = current table)
    $children = TableMaster::where('parent_id', $header->id)->get();

    // For each child, get its fields
    $childFields = [];
    foreach ($children as $child) {
        $childFields[$child->table_name] = FieldMaster::where('table_id', $child->id)->get();
    }

    return view('dynamic_form.show_tabs', compact('header', 'headerFields', 'children', 'childFields'));
}










    // Store form data

public function storeForm(Request $request, $tableId)
{
    $table = TableMaster::findOrFail($tableId); // e.g. invoice
    $fields = FieldMaster::where('table_id', $tableId)->get();

    $rules = [];
    $data = [];

    // ---------------- HEADER DATA ----------------
    foreach ($fields as $field) {
        $inputName = 'field_' . $field->id;

        switch ($field->field_function_id) {
            case 1: // Text
                $rules[$inputName] = 'required|string';
                $data[$field->field_name] = $request->input($inputName);
                break;

            case 2: // Select
                $rules[$inputName] = 'required|string';
                $data[$field->field_name] = $request->input($inputName);
                break;

            case 3: // Key field (readonly)
                $rules[$inputName] = 'nullable|string';
                $data[$field->field_name] = $request->input($inputName);
                break;

            case 4: // Calendar (date)
                $rules[$inputName] = 'required|date';
                $data[$field->field_name] = $request->input($inputName);
                break;

            case 5: // File Upload
                $rules[$inputName] = 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048';
                if ($request->hasFile($inputName)) {
                    $filePath = $request->file($inputName)->store('uploads', 'public');
                    $data[$field->field_name] = $filePath;
                } else {
                    $data[$field->field_name] = null;
                }
                break;

            case 6: // DateTime
                $rules[$inputName] = 'required|date';
                $data[$field->field_name] = $request->input($inputName);
                break;

            case 7: // Number / Calculation
                $rules[$inputName] = 'required|numeric';
                $data[$field->field_name] = $request->input($inputName);
                break;

            case 8: // Textarea
                $rules[$inputName] = 'required|string';
                $data[$field->field_name] = $request->input($inputName);
                break;

   case 10: // Calculation (total_price)
    $qty   = $request->input('quantity'); // take directly from UI
    $price = $request->input('price');

    $data[$field->field_name] = is_numeric($qty) && is_numeric($price) ? $qty * $price : 0;
    break;





            default:
                $rules[$inputName] = 'required|string';
                $data[$field->field_name] = $request->input($inputName);
                break;
        }
    }

    // Validate header inputs
    $request->validate($rules);

    // Save HEADER (Invoice) and get its ID
    $headerId = DB::table($table->table_name)->insertGetId($data);

    // ---------------- CHILD DATA ----------------
    if ($request->has('child')) {
    foreach ($request->child as $childTableName => $rows) {
        $rowCount = count(reset($rows)); // number of rows submitted

        for ($i = 0; $i < $rowCount; $i++) {
            $rowData = [];
            foreach ($rows as $fieldName => $values) {
                $rowData[$fieldName] = $values[$i] ?? null;
            }

            // link child to header
            $rowData['invoice_id'] = $headerId;

            DB::table($childTableName)->insert($rowData);
        }
    }
}



    

    return redirect()->route('table_master.index')
        ->with('success', 'Form submitted successfully!');
}

}
