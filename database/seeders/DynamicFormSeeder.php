<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Configuration\DynamicForm;
use Illuminate\Support\Facades\DB;

class DynamicFormSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('dynamic_forms')->truncate(); // Kosongkan tabel sebelum seeding

        $path = database_path('seeders/mock/form-mock.json');

        $rekamMedisJson = file_get_contents($path);

        DynamicForm::create([
            'module' => 'patients',
            'title' => 'Rekam Medis Holistik dan Komprehensif',
            'form_definition' => json_decode($rekamMedisJson, true)
        ]);
    }
}
