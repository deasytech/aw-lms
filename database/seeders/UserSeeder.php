<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
  /**
   * Run the database seeds.
   */
  public function run(): void
  {
    // Create specific test users
    $users = [
      [
        'name' => 'Super Admin',
        'email' => 'super@admin.com',
        'phone' => '+1234567899',
        'password' => Hash::make('!12345678'),
        'role' => 'admin',
      ],
      [
        'name' => 'Admin User',
        'email' => 'admin@example.com',
        'phone' => '+1234567890',
        'password' => Hash::make('password123'),
        'role' => 'admin',
      ],
      [
        'name' => 'Instructor User',
        'email' => 'instructor@example.com',
        'phone' => '+1234567891',
        'password' => Hash::make('password123'),
        'role' => 'instructor',
      ],
      [
        'name' => 'Student User',
        'email' => 'student@example.com',
        'phone' => '+1234567892',
        'password' => Hash::make('password123'),
        'role' => 'student',
      ],
      [
        'name' => 'Premium Student',
        'email' => 'premium@example.com',
        'phone' => '+1234567893',
        'password' => Hash::make('password123'),
        'role' => 'student',
      ],
    ];

    foreach ($users as $userData) {
      User::factory()->create($userData);
    }

    // Create additional random users
    User::factory(20)->create();
  }
}
