<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FieldFunction extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'label', 'description'];

    public function fieldFunction()
{
    return $this->belongsTo(FieldFunction::class, 'field_function_id');
}

}
