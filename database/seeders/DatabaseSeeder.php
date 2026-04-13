<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Resource;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed Admin User
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin Booking',
                'password' => Hash::make(env('ADMIN_SEED_PASSWORD', 'password')),
                'is_admin' => true,
            ]
        );

        // Seed Regular User
        User::updateOrCreate(
            ['email' => 'user@example.com'],
            [
                'name' => 'Regular User',
                'password' => Hash::make(env('ADMIN_SEED_PASSWORD', 'password')),
                'is_admin' => false,
            ]
        );

        // Seed Sample Resources
        $resources = [
            [
                'name' => 'Conference Room A',
                'type' => 'Room',
                'description' => 'Large room with projector and 12-person capacity.',
            ],
            [
                'name' => 'Meeting Room B',
                'type' => 'Room',
                'description' => 'Small room for quick syncs, 4-person capacity.',
            ],
            [
                'name' => 'Studio 1',
                'type' => 'Service',
                'description' => 'Recording studio with high-end audio equipment.',
            ],
            [
                'name' => 'Tennis Court 1',
                'type' => 'Court',
                'description' => 'Outdoor clay court.',
            ],
        ];

        foreach ($resources as $resource) {
            Resource::updateOrCreate(
                ['name' => $resource['name']],
                $resource
            );
        }
    }
}
