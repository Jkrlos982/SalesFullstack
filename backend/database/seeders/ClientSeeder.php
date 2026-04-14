<?php

namespace Database\Seeders;

use App\Models\Client;
use Illuminate\Database\Seeder;

class ClientSeeder extends Seeder
{
    public function run(): void
    {
        $clients = [
            ['name' => 'Empresa ABC S.A.',       'email' => 'contacto@empresaabc.com',   'phone' => '+1-555-0101', 'address' => '123 Main St, New York, NY'],
            ['name' => 'Corporación XYZ Ltda.',  'email' => 'info@corporacionxyz.com',   'phone' => '+1-555-0102', 'address' => '456 Oak Ave, Los Angeles, CA'],
            ['name' => 'Tech Solutions Inc.',    'email' => 'sales@techsolutions.io',    'phone' => '+1-555-0103', 'address' => '789 Tech Blvd, San Francisco, CA'],
            ['name' => 'Global Trading Co.',     'email' => 'trade@globaltrading.net',   'phone' => '+1-555-0104', 'address' => '321 Commerce Dr, Chicago, IL'],
            ['name' => 'Industrias del Norte',   'email' => 'ventas@indnorte.mx',        'phone' => '+52-55-0105', 'address' => 'Av. Industrial 500, Monterrey, MX'],
            ['name' => 'Digital Services LLC',   'email' => 'hello@digitalservices.co',  'phone' => '+1-555-0106', 'address' => '654 Digital Lane, Austin, TX'],
            ['name' => 'Distribuidora Sur',      'email' => 'dist@distribuidorasur.com', 'phone' => '+1-555-0107', 'address' => '987 South Rd, Miami, FL'],
            ['name' => 'Alpha Consulting',       'email' => 'alpha@alphaconsult.org',    'phone' => '+1-555-0108', 'address' => '111 Consulting Way, Boston, MA'],
            ['name' => 'Beta Logistics Group',   'email' => 'ops@betalogistics.com',     'phone' => '+1-555-0109', 'address' => '222 Logistics Pkwy, Dallas, TX'],
            ['name' => 'Gamma Retail Stores',    'email' => 'retail@gammastore.com',     'phone' => '+1-555-0110', 'address' => '333 Retail Ave, Seattle, WA'],
            ['name' => 'Delta Manufacturing',    'email' => 'mfg@deltamfg.com',          'phone' => '+1-555-0111', 'address' => '444 Factory Rd, Detroit, MI'],
            ['name' => 'Epsilon Finance Corp.',  'email' => 'finance@epsiloncorp.com',   'phone' => '+1-555-0112', 'address' => '555 Finance St, New York, NY'],
            ['name' => 'Zeta Healthcare Ltd.',   'email' => 'care@zetahealth.com',       'phone' => '+1-555-0113', 'address' => '666 Health Blvd, Phoenix, AZ'],
            ['name' => 'Eta Education Center',   'email' => 'edu@etaeducation.org',      'phone' => '+1-555-0114', 'address' => '777 Campus Dr, Denver, CO'],
            ['name' => 'Theta Hospitality Grp.', 'email' => 'host@thetahotel.com',       'phone' => '+1-555-0115', 'address' => '888 Hotel Row, Las Vegas, NV'],
        ];

        foreach ($clients as $client) {
            Client::firstOrCreate(['email' => $client['email']], array_merge($client, ['active' => true]));
        }
    }
}
