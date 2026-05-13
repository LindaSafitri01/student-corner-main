<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Buat roles (kalau belum ada)
        $adminRole = Role::create(['name' => 'admin', 'guard_name' => 'admin']);
        $operatorRole = Role::create(['name' => 'operator', 'guard_name' => 'admin']);
        $magangRole = Role::create(['name' => 'operator magang', 'guard_name' => 'admin']);
        $kepegawaianRole = Role::create(['name' => 'operator kepegawaian', 'guard_name' => 'admin']);

        // Admin
        $admin = Admin::factory()->create([
            'username' => 'admin',
        ]);
        $admin->assignRole($adminRole);

        // Operator
        $operator = Admin::factory()->create([
            'username' => 'operator',
        ]);
        $operator->assignRole($operatorRole);

        // Operator Magang
        $magang = Admin::factory()->create([
            'username' => 'operator magang',
        ]);
        $magang->assignRole($magangRole);

        // Operator Kepegawaian
        $kepegawaian = Admin::factory()->create([
            'username' => 'operator kepegawaian',
        ]);
        $kepegawaian->assignRole($kepegawaianRole);
    }

    /* public function run(): void
    {
        // Roles (AMAN, tidak duplikat)
        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'admin']);
        $operatorRole = Role::firstOrCreate(['name' => 'operator', 'guard_name' => 'admin']);
        $magangRole = Role::firstOrCreate(['name' => 'operator magang', 'guard_name' => 'admin']);
        $kepegawaianRole = Role::firstOrCreate(['name' => 'operator kepegawaian', 'guard_name' => 'admin']);

        // Admin
        $admin = Admin::firstOrCreate( //AMAN, tidak duplikat
            ['username' => 'admin'],
            ['password' => Hash::make('password')], //password default, bisa diubah setelah login pertama kali
        );
        $admin->syncRoles($adminRole); //biar aman, kalau sudah ada, tetap update role-nya

        $operator = Admin::firstOrCreate(
            ['username' => 'operator'],
             ['password' => Hash::make('password')]
        );
        $operator->syncRoles($operatorRole);

        $magang = Admin::firstOrCreate(
            ['username' => 'operator magang'],
            ['password' => Hash::make('password')]
        );
        $magang->syncRoles($magangRole);

        $kepegawaian = Admin::firstOrCreate(
            ['username' => 'operator kepegawaian'],
            ['password' => Hash::make('password')]
        );
        $kepegawaian->syncRoles($kepegawaianRole);
    } */
}
 