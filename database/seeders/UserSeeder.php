<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        
       User::factory()->create([
            'name' => 'Mike Browne',
            'email' => 'phelandhu@gmail.com',
        ]);

        User::factory()->create([
            'name' => 'Test User One',
            'email' => 'test1@example.com',
        ]);

        User::factory()->create([
            'name' => 'Test User Two',
            'email' => 'test2@example.com',
        ]);

        User::factory()->create([
            'name' => 'Test User Three',
            'email' => 'test3@example.com',
        ]);

        User::factory()->create([
            'name' => 'Test User Four',
            'email' => 'test4@example.com',
        ]);

        User::factory()->create([
            'name' => 'Test User Five',
            'email' => 'test5@example.com',
        ]);

        User::factory()->create([
            'name' => 'Test User Six',
            'email' => 'test6@example.com',
        ]);

        User::factory()->create([
            'name' => 'Test User Seven',
            'email' => 'test7@example.com',
        ]);

        User::factory()->create([
            'name' => 'Test User Eight',
            'email' => 'test8@example.com',
        ]);

        User::factory()->create([
            'name' => 'Test User Nine',
            'email' => 'test9@example.com',
        ]);

        User::factory()->create([
            'name' => 'Test User Ten',
            'email' => 'test10@example.com',
        ]);

    }
}
