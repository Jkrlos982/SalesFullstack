<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            ['name' => 'Laptop Pro 15"',          'description' => 'High-performance laptop with 16GB RAM',       'price' => 1299.99, 'stock' => 25,  'active' => true],
            ['name' => 'Wireless Mouse',           'description' => 'Ergonomic wireless mouse with long battery',  'price' => 29.99,   'stock' => 100, 'active' => true],
            ['name' => 'USB-C Hub 7-in-1',         'description' => 'Multi-port hub with HDMI, USB and SD card',   'price' => 49.99,   'stock' => 60,  'active' => true],
            ['name' => 'Mechanical Keyboard',      'description' => 'RGB mechanical keyboard, Cherry MX switches', 'price' => 89.99,   'stock' => 40,  'active' => true],
            ['name' => '27" 4K Monitor',           'description' => '4K UHD IPS monitor with USB-C',              'price' => 499.99,  'stock' => 15,  'active' => true],
            ['name' => 'Webcam HD 1080p',          'description' => 'Full HD webcam with built-in microphone',     'price' => 79.99,   'stock' => 50,  'active' => true],
            ['name' => 'Noise-Cancelling Headset', 'description' => 'Professional headset with ANC',              'price' => 149.99,  'stock' => 30,  'active' => true],
            ['name' => 'Portable SSD 1TB',         'description' => 'USB 3.2 portable SSD drive',                 'price' => 109.99,  'stock' => 45,  'active' => true],
            ['name' => 'Office Chair Ergonomic',   'description' => 'Lumbar support ergonomic office chair',       'price' => 299.99,  'stock' => 10,  'active' => true],
            ['name' => 'Standing Desk Converter',  'description' => 'Height-adjustable desk converter',            'price' => 199.99,  'stock' => 8,   'active' => true],
            ['name' => 'Smartphone Samsung S24',   'description' => 'Latest Samsung flagship phone',               'price' => 899.99,  'stock' => 20,  'active' => true],
            ['name' => 'Tablet iPad Air',          'description' => 'Apple iPad Air with M2 chip',                 'price' => 749.99,  'stock' => 18,  'active' => true],
            ['name' => 'Smart Watch Series 9',     'description' => 'Apple Watch with health tracking',            'price' => 399.99,  'stock' => 35,  'active' => true],
            ['name' => 'Bluetooth Speaker',        'description' => 'Portable waterproof Bluetooth speaker',       'price' => 59.99,   'stock' => 70,  'active' => true],
            ['name' => 'Power Bank 20000mAh',      'description' => 'High-capacity fast-charge power bank',        'price' => 39.99,   'stock' => 80,  'active' => true],
            ['name' => 'HDMI Cable 2m',            'description' => '4K HDMI 2.1 cable',                          'price' => 14.99,   'stock' => 150, 'active' => true],
            ['name' => 'Laptop Stand Aluminum',    'description' => 'Adjustable aluminum laptop stand',            'price' => 34.99,   'stock' => 55,  'active' => true],
            ['name' => 'Wireless Charger Pad',     'description' => '15W wireless charging pad',                   'price' => 24.99,   'stock' => 0,   'active' => true],
            ['name' => 'VR Headset Pro',           'description' => 'Virtual reality headset, standalone',         'price' => 449.99,  'stock' => 0,   'active' => false],
            ['name' => 'Network Switch 8-port',    'description' => 'Gigabit unmanaged network switch',            'price' => 39.99,   'stock' => 25,  'active' => true],
        ];

        foreach ($products as $product) {
            Product::firstOrCreate(['name' => $product['name']], $product);
        }
    }
}
