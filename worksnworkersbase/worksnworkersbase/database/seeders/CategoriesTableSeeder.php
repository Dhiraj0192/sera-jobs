<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategoriesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $categories = [
            [
                'name' => 'Architecture / Interior Designing',
                'slug' => 'architecture-interior-designing',
                'description' => '',
                'type' => 'job',
                'parent_id' => 0
            ],
            [
                'name' => 'Construction / Engineering / Architects',
                'slug' => 'construction-engineering-architects',
                'description' => '',
                'type' => 'job',
                'parent_id' => 0
            ],
            [
                'name' => 'Commercial / Logistics / Supply Chain',
                'slug' => 'commercial-logistics-supply-chain',
                'description' => '',
                'type' => 'job',
                'parent_id' => 0
            ],
            [
                'name' => 'Creative / Graphics / Designing',
                'slug' => 'creative-graphics-designing',
                'description' => '',
                'type' => 'job',
                'parent_id' => 0
            ],
            [
                'name' => 'Hospitality',
                'slug' => 'hospitality',
                'description' => '',
                'type' => 'job',
                'parent_id' => 0
            ],
            [
                'name' => 'Others',
                'slug' => 'others',
                'description' => '',
                'type' => 'job',
                'parent_id' => 0
            ],
            [
                'name' => 'NGO / INGO / Social work',
                'slug' => 'ngo-ingo-social-work',
                'description' => '',
                'type' => 'job',
                'parent_id' => 0
            ],
            [
                'name' => 'Teaching / Education',
                'slug' => 'teaching-education',
                'description' => '',
                'type' => 'job',
                'parent_id' => 0
            ],
            [
                'name' => 'General Mgmt. / Administration / Operations',
                'slug' => 'general-mgmt-administration-operations',
                'description' => '',
                'type' => 'job',
                'parent_id' => 0
            ],
            [
                'name' => 'Healthcare / Pharma / Biotech / Medical / R&D',
                'slug' => 'healthcare-pharma-biotech-medical-rd',
                'description' => '',
                'type' => 'job',
                'parent_id' => 0
            ],
            [
                'name' => 'Human Resource /Org. Development',
                'slug' => 'human-resource-org-development',
                'description' => '',
                'type' => 'job',
                'parent_id' => 0
            ],
            [
                'name' => 'Sales / Public Relations',
                'slug' => 'sales-public-relations',
                'description' => '',
                'type' => 'job',
                'parent_id' => 0
            ],
            [
                'name' => 'Research and Development',
                'slug' => 'research-and-development',
                'description' => '',
                'type' => 'job',
                'parent_id' => 0
            ],
            [
                'name' => 'Production / Maintenance / Quality',
                'slug' => 'production-maintenance-quality',
                'description' => '',
                'type' => 'job',
                'parent_id' => 0
            ],
            [
                'name' => 'Marketing / Advertising / Customer Service',
                'slug' => 'marketing-advertising-customer-service',
                'description' => '',
                'type' => 'job',
                'parent_id' => 0
            ],
            [
                'name' => 'Legal Services',
                'slug' => 'legal-services',
                'description' => '',
                'type' => 'job',
                'parent_id' => 0
            ],
            [
                'name' => 'Accounting / Finance',
                'slug' => 'accounting-finance',
                'description' => '',
                'type' => 'job',
                'parent_id' => 0
            ],
            [
                'name' => 'Banking / Insurance /Financial Services',
                'slug' => 'banking-insurance-financial-services',
                'description' => '',
                'type' => 'job',
                'parent_id' => 0
            ],
            [
                'name' => 'Fashion / Textile Designing',
                'slug' => 'fashion-textile-designing',
                'description' => '',
                'type' => 'job',
                'parent_id' => 0
            ],
            [
                'name' => 'Secretarial / Front Office / Data Entry',
                'slug' => 'secretarial-front-office-data-entry',
                'description' => '',
                'type' => 'job',
                'parent_id' => 0
            ],
            [
                'name' => 'IT & Telecommunication',
                'slug' => 'it-telecommunication',
                'description' => '',
                'type' => 'job',
                'parent_id' => 0
            ],
            [
                'name' => 'Protective / Security Services',
                'slug' => 'protective-security-services',
                'description' => '',
                'type' => 'job',
                'parent_id' => 0
            ],
            [
                'name' => 'Journalism / Editor / Media',
                'slug' => 'journalism-editor-media',
                'description' => '',
                'type' => 'job',
                'parent_id' => 0
            ]
        ];

        DB::table('categories')->insert($categories);
    }
}
