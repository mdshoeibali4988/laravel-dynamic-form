<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FieldMaster extends Model
{
    protected $fillable = ['table_id','field_name','field_label','datatype','field_size','field_function_id','field_value'];

    public function table()
    {
        return $this->belongsTo(TableMaster::class, 'table_id');
    }
    public function fieldFunction()
    {
        return $this->belongsTo(FieldFunction::class, 'field_function_id');
    }

}
