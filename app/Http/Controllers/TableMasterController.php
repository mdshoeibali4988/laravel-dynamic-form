<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TableMaster;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use App\Models\FieldMaster;


class TableMasterController extends Controller
{
    /**
     * Show all tables
     */
    



public function destroy($id){
    $tableMaster= TableMaster::findOrFail($id);
    if(DB::getSchemaBuilder()->hasTable($tableMaster->table_name)){
        DB::statement("Drop Table {$tableMaster->table_name}");
    }
    $tableMaster->delete();

    return redirect()->route('table_master.index')->with('success', 'Table and records deleted successfully.');
}    

public function index(Request $request)
{
    // 1. Get all tables
    $tables = TableMaster::all();

    // Initialize variables
    $selectedTable = null;
    $fields = [];
    $records = [];

    // 2. Check if a table is selected via query parameter
    if ($request->has('table_id')) {
        $selectedTable = TableMaster::find($request->get('table_id'));

        if ($selectedTable) {
            // 3. If view_records=1, fetch table records
            if ($request->has('view_records')) {
                // Fetch all fields for header
                $fields = $selectedTable->fields;

                // Fetch all records from the actual table
                $records = \DB::table($selectedTable->table_name)->get();
            } else {
                // Otherwise, show fields (Manage Fields)
                $fields = $selectedTable->fields;
            }
        }
    }

    // 4. Return view with all variables
    return view('table_master.index', compact('tables', 'selectedTable', 'fields', 'records'));
}


    /**
     * Show form to create a new table
     */
    public function create()
    {    $allTables = TableMaster::all();

        return view('table_master.create', compact('allTables'));
    }

    /**
     * Store table metadata and dynamically create table in DB
     */
    public function store(Request $request)
    {
        // Validate input
        $request->validate([
            'table_name'  => 'required|alpha_dash|unique:table_masters,table_name',
            'table_label' => 'required',
            'table_class' => 'required',
            'parent_id' => 'nullable|exists:table_masters,id'

        ]);

        // 1. Save metadata in table_master
        $tableMaster = TableMaster::create([
            'table_name'  => $request->table_name,
            'table_label' => $request->table_label,
            'table_class' => $request->table_class,
            'parent_id'   => $request->parent_id,
        ]);

        // 2. Create the physical table in DB if it doesn't exist
        $tableName = $request->table_name;

        if (!Schema::hasTable($tableName)) {
            Schema::create($tableName, function (Blueprint $table) {
                $table->id();
                $table->timestamps();
            });
        }

        // 3. Redirect back to index with success message
        return redirect()
            ->route('table_master.index')
            ->with('success', 'Table created successfully!');
    }




    

    public function manageFields($id)
{
    $table = TableMaster::findOrFail($id);
    $fields = FieldMaster::where('table_id', $id)->get();

    return view('table_master.manage_fields', compact('table', 'fields'));
}


    public function edit($id)
    {
        $table = TableMaster::findOrFail($id);
            $allTables = TableMaster::all();
    $allTables = TableMaster::where('id', '!=', $id)->get(); // exclude self
    return view('table_master.edit', compact('table', 'allTables'));
        return view('table_master.edit', compact('table', 'allTables'));
    }

/**
 * Return records HTML for a given tableId (AJAX).
 */

public function update(Request $request, $id)
{
    $request->validate([
        'table_name' => 'required|string|max:255',
        'display_name' => 'nullable|string|max:255',
        'parent_id' => 'nullable|integer|exists:table_masters,id',
    ]);

    $table = TableMaster::findOrFail($id);
    $table->update($request->only(['table_name', 'display_name', 'parent_id']));

    return redirect()->route('table_master.index')->with('success', 'Table updated successfully!');
}



}


