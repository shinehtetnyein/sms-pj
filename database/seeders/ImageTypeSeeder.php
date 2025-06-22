<?php

namespace Database\Seeders;

use App\Models\ImageType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class ImageTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        ImageType::truncate();
        Schema::enableForeignKeyConstraints();

        $columns = ['id', 'name'];
        $values = [
            [1, 'Type A'],
            [2, 'Type B'],
            [3, 'Type C'],
        ];

        foreach ($values as $value) {
            ImageType::create(array_combine($columns, $value));
        }
    }
}
