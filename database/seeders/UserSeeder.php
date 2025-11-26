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

        $columns = ['name', 'email', 'password', 'role_id'];
        $values = [
            ['admin1', 'admin@gmail.com', bcrypt('123'), 1],
        ];

        foreach ($values as $key => $value) {
            User::create(array_combine($columns, $value));
        }
    }
}
