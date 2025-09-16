<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FieldFunctionsSeeder extends Seeder
{
    public function run(): void
    {
        $functions = [
            ['name' => 'text',          'label' => 'To be entered'],
            ['name' => 'select',        'label' => 'Select from list'],
            ['name' => 'key_field',     'label' => 'Key field'],
            ['name' => 'calendar',      'label' => 'Calendar'],
            ['name' => 'file_upload',   'label' => 'File upload'],
            ['name' => 'datetime',      'label' => 'Date time'],
            ['name' => 'calculations',  'label' => 'Calculations'],
            ['name' => 'textarea',      'label' => 'To be entered multiple lines'],
        ];

        DB::table('field_functions')->insert($functions);
    }
}
