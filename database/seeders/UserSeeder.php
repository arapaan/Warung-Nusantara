<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Role::create([             
                'name'  => 'Customer',
                'guard_name'  => 'web',
            ]);

        Role::create([
            'name'  => 'Admin',
            'guard_name'  => 'web',
        ]);

        DB::table('users')->insert([
            [
                'id'    => 1,
                'name'  => 'Budi',
                'email' => 'budi@gmail.com',
                'password'  => Hash::make('password'),
                'role'  => 'customer',
            ],
            [
                'id'    => 2,
                'name'  => 'Sari',
                'email' => 'sari@gmail.com',
                'password'  => Hash::make('password'),
                'role'  => 'customer',
            ],
            [
                'id'    => 3,
                'name'  => 'Hendra',
                'email' => 'hendra@gmail.com',
                'password'  => Hash::make('password'),
                'role'  => 'admin',
            ],
        ]);

        $customer1 = User::find(1);
        $customer1->assignRole('Customer');
        $customer2 = User::find(2);
        $customer2->assignRole('Customer');
        $admin = User::find(3);
        $admin->assignRole('Admin');
    }
}
