<?php

use App\Http\Controllers\TableMasterController;
use App\Http\Controllers\FieldMasterController;
use App\Http\Controllers\DynamicFormController;




Route::get('/', function () {
    return redirect()->route('table_master.index');
});

// ======================
// Table Master
// ======================
Route::get('/table_master', [TableMasterController::class, 'index'])->name('table_master.index');
Route::get('/table_master/create', [TableMasterController::class, 'create'])->name('table_master.create');
Route::post('/table_master/store', [TableMasterController::class, 'store'])->name('table_master.store');
Route::get('/table-master/{id}/manage-fields', [TableMasterController::class, 'manageFields'])
    ->name('table_master.manage_fields');

// ======================
// Field Master
// ======================
Route::get('/field_master/create/{table_id}', [FieldMasterController::class, 'create'])->name('field_master.create');
Route::post('/field_master/store', [FieldMasterController::class, 'store'])->name('field_master.store');

// ======================
// Dynamic Form
// ======================
Route::get('/dynamic-form/{tableId}', [DynamicFormController::class, 'showForm'])->name('dynamic_form.show');
Route::post('/dynamic-form/{tableId}', [DynamicFormController::class, 'storeForm'])->name('dynamic_form.store');

// Optional: if you want a table-specific create form route
Route::get('/table-master/{id}/create-form', [DynamicFormController::class, 'showForm'])->name('table_master.create_form');
Route::post('/table-master/{id}/create-form', [DynamicFormController::class, 'storeForm'])->name('table_master.store_form');





// Load records HTML (AJAX) for a dynamic table
Route::get('/dynamic_form/{tableId}/records', [TableMasterController::class, 'getRecords'])
    ->name('dynamic_form.records');

// Return JSON for one record to edit (AJAX)
Route::get('/dynamic_form/{tableId}/records/{id}/edit', [TableMasterController::class, 'editRecord'])
    ->name('dynamic_form.records.edit');

// Update a record (AJAX, we will send _method=PUT)
Route::put('/dynamic_form/{tableId}/records/{id}', [TableMasterController::class, 'updateRecord'])
    ->name('dynamic_form.records.update');

// Delete a record (AJAX)
Route::delete('/dynamic_form/{tableId}/records/{id}', [TableMasterController::class, 'deleteRecord'])
    ->name('dynamic_form.records.delete');





// returns rendered HTML partial (records table)
Route::get('/dynamic_form/{tableId}/records', [DynamicFormController::class, 'viewRecords'])
    ->name('dynamic_form.records');

// returns JSON for a specific record (fields + values)
Route::get('/dynamic_form/{tableId}/records/{id}/edit', [DynamicFormController::class, 'edit'])
    ->name('dynamic_form.records.edit');

// update (accepts method spoofing: POST with _method=PUT)
Route::put('/dynamic_form/{tableId}/records/{id}', [DynamicFormController::class, 'update'])
    ->name('dynamic_form.records.update');

// delete
Route::delete('/dynamic_form/{tableId}/records/{id}', [DynamicFormController::class, 'destroy'])
    ->name('dynamic_form.records.delete');





Route::delete('/table_master/{id}', [TableMasterController::class, 'destroy'])->name('table_master.destroy');




Route::delete('/field_master/{id}', [FieldMasterController::class, 'destroy'])->name('field_master.destroy');

Route::resource('table_master', TableMasterController::class);


