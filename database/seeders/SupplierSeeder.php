<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Supplier;

class SupplierSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $suppliers = [
            [
                'company_name' => 'TechCore Distributors',
                'contact_name' => 'Mario Santos',
                'email'        => 'mario@techcore.com',
                'phone'        => '09171234567',
                'address'      => 'Makati City, Metro Manila',
                'status'       => 'active',
            ],
            [
                'company_name' => 'PCHub Philippines',
                'contact_name' => 'Anna Reyes',
                'email'        => 'anna@pchub.ph',
                'phone'        => '09281234567',
                'address'      => 'Quezon City, Metro Manila',
                'status'       => 'active',
            ],
            [
                'company_name' => 'DataLink Supply Co.',
                'contact_name' => 'Carlo Mendoza',
                'email'        => 'carlo@datalink.com',
                'phone'        => '09391234567',
                'address'      => 'Cebu City, Cebu',
                'status'       => 'active',
            ],
        ];

        foreach ($suppliers as $supplier) {
            Supplier::create($supplier);
        }
    }
}
