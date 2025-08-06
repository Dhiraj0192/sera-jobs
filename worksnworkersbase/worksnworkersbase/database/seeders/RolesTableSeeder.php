<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
    	$roles = [
            [
            	'title' => 'Admin',
            	'slug' => 'admin',
            	'status' => 1,
            	'created_at' => date('Y-m-d H:i:s'),
            	'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
            	'title' => 'Employer',
            	'slug' => 'employer',
            	'status' => 1,
                'created_at' => date('Y-m-d H:i:s'),
            	'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
            	'title' => 'Candidate',
            	'slug' => 'candidate',
            	'status' => 1,
                'created_at' => date('Y-m-d H:i:s'),
            	'updated_at' => date('Y-m-d H:i:s'),
            ],
        ];

        DB::table('roles')->insert($roles);
    }
}
