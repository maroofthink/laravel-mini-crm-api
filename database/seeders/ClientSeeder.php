<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\Note;
use App\Models\User;
use Illuminate\Database\Seeder;

class ClientSeeder extends Seeder
{
    public function run(): void
    {
        $admin   = User::where('email', 'admin@clientflow.test')->first();
        $manager = User::where('email', 'manager@clientflow.test')->first();

        $demoClients = [
            [
                'created_by'   => $admin->id,
                'name'         => 'Catherine Whitmore',
                'email'        => 'c.whitmore@novabuildtech.com',
                'phone'        => '+1-415-555-0192',
                'company_name' => 'NovaBuild Technologies',
                'address'      => '480 Market Street, Suite 900, San Francisco, CA 94105',
                'status'       => 'active',
                'notes'        => 'Long-term enterprise client. Prefers weekly status calls every Monday morning.',
            ],
            [
                'created_by'   => $admin->id,
                'name'         => 'Daniel Okafor',
                'email'        => 'dokafor@meridianlogistics.io',
                'phone'        => '+1-312-555-0847',
                'company_name' => 'Meridian Logistics',
                'address'      => '233 N Michigan Ave, Chicago, IL 60601',
                'status'       => 'active',
                'notes'        => 'Requires NDA before any project documents are shared.',
            ],
            [
                'created_by'   => $manager->id,
                'name'         => 'Priya Nair',
                'email'        => 'priya.nair@luminaryhealthcare.com',
                'phone'        => '+1-646-555-3211',
                'company_name' => 'Luminary Healthcare',
                'address'      => '350 5th Ave, New York, NY 10118',
                'status'       => 'active',
                'notes'        => 'HIPAA compliance required for all integrations.',
            ],
            [
                'created_by'   => $manager->id,
                'name'         => 'Thomas Krueger',
                'email'        => 't.krueger@alpharetail.de',
                'phone'        => '+49-89-555-0034',
                'company_name' => 'Alpha Retail GmbH',
                'address'      => 'Leopoldstraße 8, 80802 Munich, Germany',
                'status'       => 'inactive',
                'notes'        => 'Contract renewal pending since Q4. Follow up with regional account manager.',
            ],
            [
                'created_by'   => $admin->id,
                'name'         => 'Sofia Mendez',
                'email'        => 'sofia@sunrisedigital.mx',
                'phone'        => '+52-55-555-7801',
                'company_name' => 'Sunrise Digital Studio',
                'address'      => 'Paseo de la Reforma 222, CDMX, Mexico',
                'status'       => 'archived',
                'notes'        => 'Project completed. Client relationship archived after final delivery in 2024.',
            ],
        ];

        foreach ($demoClients as $data) {
            $client = Client::create($data);

            Note::create([
                'created_by'   => $data['created_by'],
                'notable_type' => Client::class,
                'notable_id'   => $client->id,
                'title'        => 'Initial onboarding note',
                'body'         => 'Client onboarded successfully. Account verified and welcome email sent.',
            ]);
        }

        Client::factory()
            ->count(20)
            ->active()
            ->create(['created_by' => $admin->id]);
    }
}
