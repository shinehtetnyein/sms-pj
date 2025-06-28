<?php

namespace Database\Seeders;

use App\Models\Program;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class ProgramSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        Program::truncate();
        Schema::enableForeignKeyConstraints();

        $columns = ['id', 'unit_no', 'unit_title', 'description', 'class_type_id', 'unit_owner_id'];
        $values = [
            [1, '10', 'Programming', 'Example Description...', 1, 1],
            [2, '11', 'Civil', 'Example Description...', 2, 2],
            [3, '12', 'Business Management', 'Example Description...', 3, 1],
        ];

        foreach ($values as $value) {
            Program::create(array_combine($columns, $value));
        }
    }
}
