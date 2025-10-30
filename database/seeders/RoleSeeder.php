<?php

namespace Database\Seeders;
 use Spatie\Permission\Models\Role;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
public function run() {
    Role::firstOrCreate(['name'=>'admin']);
    Role::firstOrCreate(['name'=>'doctor']);
    Role::firstOrCreate(['name'=>'lab']);
}

}
