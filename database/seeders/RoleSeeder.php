<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $columns = ['id', 'name'];
        $items = [
            [1, 'admin'],
            [2, 'teacher'],
            [3, 'librarian'],
            [4, 'student'],
        ];

        foreach ($items as $key => $item) {
            Role::create(array_combine($columns, $item));
        }
    }
}
