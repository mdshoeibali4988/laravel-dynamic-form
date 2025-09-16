<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;



class TableMaster extends Model
{
    use HasFactory;

    protected $table = 'table_masters'; // ✅ use plural
    protected $fillable = ['table_name', 'table_label', 'table_class', 'parent_id'];

    public function fields()
    {
        return $this->hasMany(FieldMaster::class, 'table_id');
    }

    public function parent()
    {
        return $this->belongsTo(TableMaster::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(TableMaster::class, 'parent_id');
    }

}




