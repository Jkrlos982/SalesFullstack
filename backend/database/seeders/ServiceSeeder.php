<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $laptopId  = Product::where('name', 'Laptop Pro 15"')->value('id');
        $monitorId = Product::where('name', '27" 4K Monitor')->value('id');
        $chairId   = Product::where('name', 'Office Chair Ergonomic')->value('id');

        $services = [
            ['name' => 'Laptop Setup & Configuration',   'description' => 'Initial setup and software configuration for laptop',        'price' => 79.99,  'available' => true,  'required_product_id' => $laptopId],
            ['name' => 'Monitor Calibration Service',    'description' => 'Professional color calibration for monitor',                  'price' => 49.99,  'available' => true,  'required_product_id' => $monitorId],
            ['name' => 'Ergonomic Assessment',           'description' => 'Workplace ergonomic assessment and adjustment',               'price' => 99.99,  'available' => true,  'required_product_id' => $chairId],
            ['name' => 'IT Support Plan - Basic',        'description' => '1-month basic IT support and helpdesk service',               'price' => 49.99,  'available' => true,  'required_product_id' => null],
            ['name' => 'IT Support Plan - Premium',      'description' => '1-month premium IT support with on-site visits',              'price' => 149.99, 'available' => true,  'required_product_id' => null],
            ['name' => 'Data Backup & Recovery Setup',   'description' => 'Cloud backup configuration and recovery plan setup',          'price' => 89.99,  'available' => true,  'required_product_id' => null],
            ['name' => 'Network Installation',           'description' => 'Office network cabling and configuration',                    'price' => 199.99, 'available' => true,  'required_product_id' => null],
            ['name' => 'Cybersecurity Audit',            'description' => 'Full security audit of company IT infrastructure',            'price' => 299.99, 'available' => true,  'required_product_id' => null],
            ['name' => 'Software Training Session',      'description' => '2-hour one-on-one software training for your team',           'price' => 119.99, 'available' => true,  'required_product_id' => null],
            ['name' => 'Device Recycling & Disposal',    'description' => 'Certified secure disposal of old devices and hard drives',    'price' => 39.99,  'available' => false, 'required_product_id' => null],
        ];

        foreach ($services as $service) {
            Service::firstOrCreate(['name' => $service['name']], $service);
        }
    }
}
