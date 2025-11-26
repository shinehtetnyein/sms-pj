<?php

namespace Database\Seeders;

use App\Models\Grade;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GradeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $columns = ['id', 'name'];
        $items = [
            [1, 'Grade(1)'],
            [2, 'Grade(2)'],
            [3, 'Grade(3)'],
            [4, 'Grade(4)'],
            [5, 'Grade(5)'],
            [6, 'Grade(6)'],
            [7, 'Grade(7)'],
            [8, 'Grade(8)'],
            [9, 'Grade(9)'],
            [10, 'Grade(10)'],
            [11, 'Grade(11)'],
        ];

        foreach ($items as $key => $item) {
            Grade::create(array_combine($columns, $item));
        }
    }
}
