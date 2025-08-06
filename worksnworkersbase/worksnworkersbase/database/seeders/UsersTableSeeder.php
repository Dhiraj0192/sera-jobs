<?php

namespace Database\Seeders;

use App\Models\EmployerDetail;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Admins
        $adminRole = Role::where('title', 'Admin')->first();

        $users = [
            [
            	'name' => 'Admin',
            	'email' => 'admin@admin.com',
            	'password' => bcrypt('letmein@123#'),
                'role_id' => $adminRole->id,
            	'email_verified_at' => date('Y-m-d H:i:s'),
                'created_at' => date('Y-m-d H:i:s'),
            	'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
            	'name' => 'Sudeep',
            	'email' => 'bjr.sudeep@gmail.com',
            	'password' => bcrypt('password'),
                'role_id' => $adminRole->id,
            	'email_verified_at' => date('Y-m-d H:i:s'),
                'created_at' => date('Y-m-d H:i:s'),
            	'updated_at' => date('Y-m-d H:i:s'),
            ],
        ];

        DB::table('users')->insert($users);
        
        // Employers
        $employerRole = Role::where('title', 'Employer')->first();

        $employer = User::create([
            'name'      =>  'Reverhub',
            'email'     =>  'bjr.sudeep+employer@gmail.com',
            'password'  =>  bcrypt('password'),
            'phone'  =>  '981-8079563',
            'address'  =>  'Tinkune, Kathmandu, Nepal.',
            'role_id'   =>  $employerRole->id,
            'email_verified_at' => date('Y-m-d'),
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        EmployerDetail::create([
            'employer_id' => $employer->id,
            'description' => '<p>Rever Hub Pvt. Ltd. is an Software development company in Nepal that deals with all kinds Web and software solutions. Strong and energetic teams are always ready to help you with any problems in this field.</p>',
        ]);

        // Candidates
        $candidateRole = Role::where('title', 'Candidate')->first();

        User::create([
            'name'      =>  'Candidate',
            'email'     =>  'bjr.sudeep+candidate@gmail.com',
            'password'  =>  bcrypt('password'),
            'role_id'   =>  $candidateRole->id,
            'email_verified_at' => date('Y-m-d'),
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
    }
}
