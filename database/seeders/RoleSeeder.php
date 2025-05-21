<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\User;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = ['super admin', 'admin', 'user'];
        foreach ($roles as $role) {
            Role::firstOrCreate(['name' => $role]);
        }
        // Assign role ke user pertama (super admin), kedua (admin), ketiga (user) jika ada
        $users = User::take(3)->get();
        if ($users->count() > 0) $users[0]->roles()->sync([Role::where('name','super admin')->first()->id]);
        if ($users->count() > 1) $users[1]->roles()->sync([Role::where('name','admin')->first()->id]);
        if ($users->count() > 2) $users[2]->roles()->sync([Role::where('name','user')->first()->id]);
    }
}
