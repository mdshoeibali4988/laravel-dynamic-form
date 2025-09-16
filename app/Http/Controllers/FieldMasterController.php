<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FieldMaster;
use App\Models\TableMaster;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use App\Models\FieldFunction;
use Illuminate\Support\Facades\DB;



class FieldMasterController extends Controller
{


public function destroy($id)
    {
        // Find field master record
        $field = FieldMaster::findOrFail($id);

        // Get table name and column name
        $tableName = $field->table_name;
        $columnName = $field->field_name;

        // Drop the column if table & column exist
        if (DB::getSchemaBuilder()->hasTable($tableName)) {
            if (DB::getSchemaBuilder()->hasColumn($tableName, $columnName)) {
                DB::statement("ALTER TABLE {$tableName} DROP COLUMN {$columnName}");
            }
        }

        // Delete record from field_master
        $field->delete();

        return redirect()->route('table_master.index')
                         ->with('success', 'Field and column deleted successfully.');
    }



public function create($table_id)
{
    $table = TableMaster::findOrFail($table_id);
    $fieldFunctions = FieldFunction::all(); // Fetch all functions

    return view('field_master.create', compact('table', 'fieldFunctions'));
}


    public function store(Request $request)
{
    $request->validate([
        'table_id'       => 'required|exists:table_masters,id',
        'field_name' => 'required',
        'field_label'    => 'required|string',
        'datatype'       => 'required|string',   // must be required
        'field_size'     => 'nullable|integer',
    'field_function_id' => 'required|exists:field_functions,id',
     'field_value'       => 'nullable', 
    ]);

    // 1. Save metadata in field_masters
    $field = FieldMaster::create([
        'table_id'       => $request->table_id,
        'field_name'     => $request->field_name,
        'field_label'    => $request->field_label,
        'datatype'       => $request->datatype,   // correct key
        'field_size'     => $request->field_size,
        'field_function_id' => $request->field_function_id,
        'field_value'       => $request->field_value,
     
    ]);

    // 2. Add column dynamically to the actual table
    $table = TableMaster::find($request->table_id);
    
    if ($table) {
    $tableName = strtolower($table->table_name); // ✅ force lowercase

    if (Schema::hasTable($tableName) && !Schema::hasColumn($tableName, $request->field_name)) {
        Schema::table($tableName, function (Blueprint $t) use ($request) {
            switch (strtolower($request->datatype)) {
                case 'string':
                    $t->string($request->field_name, $request->field_size ?? 255)->nullable();
                    break;
                case 'integer':
                    $t->integer($request->field_name)->nullable();
                    break;
                case 'text':
                    $t->text($request->field_name)->nullable();
                    break;
                case 'date':
                    $t->date($request->field_name)->nullable();
                    break;
                case 'boolean':
                    $t->boolean($request->field_name)->default(0);
                    break;
            }
        });
        \Log::info("✅ Column {$request->field_name} added to {$tableName}");
    } else {
        \Log::warning("⚠️ Table {$tableName} not found or column already exists.");
    }
}


    // 3. Return success for AJAX
    return response()->json([
        'message'  => 'Field created and added to table successfully!',
        'table_id' => $request->table_id
    ]);
}

}
