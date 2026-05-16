<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\User;
use App\Models\Client;
use App\Models\Deal;
use App\Models\Interaction;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1 Admin
        User::create([
            'name' => 'System Admin',
            'email' => 'admin@crm.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // 2 Employees
        $employee1 = User::create([
            'name' => 'John Employee',
            'email' => 'employee1@crm.com',
            'password' => Hash::make('password'),
            'role' => 'employee',
        ]);

        $employee2 = User::create([
            'name' => 'Sarah Employee',
            'email' => 'employee2@crm.com',
            'password' => Hash::make('password'),
            'role' => 'employee',
        ]);

        // Clients for Employee 1
        $client1 = Client::create([
            'user_id' => $employee1->id,
            'name' => 'Tech Corp',
            'email' => 'contact@techcorp.com',
            'phone' => '123-456-7890',
            'company' => 'Tech Corp Inc',
            'address' => '123 Tech Lane',
        ]);

        $client2 = Client::create([
            'user_id' => $employee1->id,
            'name' => 'Design Studio',
            'email' => 'hello@designstudio.com',
            'phone' => '098-765-4321',
            'company' => 'Design Studio LLC',
            'address' => '456 Creative Blvd',
        ]);

        // Deals for Employee 1
        $deal1 = Deal::create([
            'client_id' => $client1->id,
            'user_id' => $employee1->id,
            'title' => 'Software Upgrade',
            'description' => 'Upgrading legacy CRM to custom Laravel solution',
            'price' => 15000.00,
            'status' => 'in_progress',
            'expected_close_date' => Carbon::now()->addDays(15),
        ]);

        $deal2 = Deal::create([
            'client_id' => $client1->id,
            'user_id' => $employee1->id,
            'title' => 'Server Maintenance',
            'description' => 'Annual server maintenance contract',
            'price' => 2000.00,
            'status' => 'won',
            'expected_close_date' => Carbon::now()->subDays(5),
        ]);

        // Interactions for Employee 1
        Interaction::create([
            'client_id' => $client1->id,
            'deal_id' => $deal1->id,
            'user_id' => $employee1->id,
            'type' => 'meeting',
            'description' => 'Discussed project scope and timeline',
            'interaction_date' => Carbon::now()->subDays(2),
        ]);

        Interaction::create([
            'client_id' => $client1->id,
            'deal_id' => null, // General client interaction
            'user_id' => $employee1->id,
            'type' => 'email',
            'description' => 'Sent company brochure',
            'interaction_date' => Carbon::now()->subDays(10),
        ]);
    }
}
