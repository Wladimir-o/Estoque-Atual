<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Permission;

use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\DB;
class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // \App\Models\User::factory(10)->create();
    
        Permission::create([
        	'name' => 'usuarios',
        	'description' => 'Acessar crud users',
        ]);

        Role::create([
        	'name' => 'usuarios',
        	'description' => 'Acessar crud users',
        ]);

          DB::table('permission_role')->insert([
          
          		'permission_id' => 1,
          		'role_id' => 1,
         ]);


         Permission::create([
        	'name' => 'relatorios',
        	'description' => 'Acessar crud users',
        ]);

        Role::create([
        	'name' => 'relatorios',
        	'description' => 'Acessar crud users',
        ]);

          DB::table('permission_role')->insert([
          
          		'permission_id' => 2,
          		'role_id' => 2,
         ]);

         Permission::create([
        	'name' => 'noticias',
        	'description' => 'Acessar crud users',
        ]);

        Role::create([
        	'name' => 'noticias',
        	'description' => 'Acessar crud users',
        ]);

          DB::table('permission_role')->insert([
          
          		'permission_id' => 3,
          		'role_id' => 3,
         ]);





         Permission::create([
        	'name' => 'categorias',
        	'description' => 'Acessar crud users',
        ]);

        Role::create([
        	'name' => 'categorias',
        	'description' => 'Acessar crud users',
        ]);

          DB::table('permission_role')->insert([
          
          		'permission_id' => 4,
          		'role_id' => 4,
         ]);



         

         User::create([
        	'name' => 'admin',
        	'email' => 'admin@admin.com',
    		'password' => bcrypt('123456'),
        ]);
    }

}