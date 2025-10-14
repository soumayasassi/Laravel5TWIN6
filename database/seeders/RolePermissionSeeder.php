<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = Role::firstOrCreate(['name'=>'admin']) ;
        $user = Role::firstOrCreate(['name'=>'user']) ;


        $permissions =[
            'create products',
            'view products',
            'update products',
            'delete products',
        ]

        ;
        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name'=>$permission]);
        }
        $admin->givePermissionTo($permissions);
        $user->givePermissionTo(['view products']);

        $u_admin = User::find(1) ;
        $u_user = User::find(2) ;

        $u_admin->assignRole($admin) ;
        $u_user->assignRole($user) ;
    }
}
