<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Organisation;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class OrganisationSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::firstOrCreate(
            ['email' => 'admin@annasetu.com'],
            [
                'name' => 'AnnaSetu Admin',
                'password' => Hash::make('password123'),
            ]
        );

        $organisation = Organisation::firstOrCreate(
            ['email' => 'ngo@annasetu.com'],
            [
                'name' => 'AnnaSetu Food NGO',
                'type' => 'ngo',
                'phone' => '9876543210',
                'address' => 'Agartala, Tripura',
                'city' => 'Agartala',
                'verification_status' => 'verified',
            ]
        );

        $user->organisations()->syncWithoutDetaching([
            $organisation->id => [
                'role' => 'admin',
                'status' => 'active',
            ]
        ]);
    }
}
