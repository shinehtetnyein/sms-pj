<?php

namespace Database\Seeders;

use App\Models\Subject;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SubjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $columns = ['name'];
        $items = [
            ['Myanmar'],
            ['English'],
            ['Mathematics'],
            ['Science'],
            ['Geometry'],
            ['History'],
            ['Chemistry'],
            ['Physics'],
            ['Biology'],
            ['Ecology'],
        ];

        foreach ($items as $key => $item) {
            Subject::create(array_combine($columns, $item));
        }
    }
}
