<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        User::truncate();
        Schema::enableForeignKeyConstraints();

        $columns = ['name', 'email', 'password'];
        $values = [
            ['admin1', 'admin1@gmail.com', bcrypt('123')],
            ['admin2', 'admin2@gmail.com', bcrypt('123')],
            ['admin3', 'admin3@gmail.com', bcrypt('123')],
            ['admin4', 'admin4@gmail.com', bcrypt('123')],
        ];

        foreach ($values as $key => $value) {
            User::create(array_combine($columns, $value));
        }
    }
}
