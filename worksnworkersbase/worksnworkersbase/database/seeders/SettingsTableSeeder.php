<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Setting::create([
            'site_name'      =>  'Works & Workers',
            'site_title'     =>  'Works & Workers',
            'default_email_address'     =>  'worksnworkers@gmail.com',
            'footer_copyright_text'     =>  'All Right Reserved.',
            'location' => 'Himalayan Bank building 3rd Floor,  Sorhakhutte Chowk, Kathmandu, Nepal.',
            'phone' => '01-4351989, 9802265466',
            'email' => 'info@worksnworkers.com',
            'social_facebook' => 'https://www.facebook.com/worksnworkers',
            'social_twitter' => 'https://twitter.com/workers_work',
            'social_linkedin' => 'https://www.linkedin.com/company/worksnworkers',
        ]);
    }
}
