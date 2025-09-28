<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        Permission::create(['name' => 'manage user']);
        Permission::create(['name' => 'delete']);

        Role::create(['name' => 'admin'])->givePermissionTo([
            'manage user','delete'
        ]);
        Role::create(['name'=>'user']);

        $admin = User::factory()->create([
            'firstName' => 'Luka',
            'lastName' => 'Modric',
            'name'=>'Luka',
            'email' => 'doncr5103@gmail.com',
            'password'=>bcrypt('00000000')
        ]);
        $admin->assignRole('admin');

        $user = User::factory()->create([
            'firstName' => 'Karim',
            'lastName' => 'Benzema',
            'name'=>'karim',
            'email' => 'benzemzk@gmail.com',
            'password'=>bcrypt('00000000')
        ]);
        $user->assignRole('user');

        Client::factory(5)->create();
        Project::factory(10)->create();
        Task::factory(20)->create();

    }
}
