<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Call all seeders in the correct order to maintain relationships
        $this->call([
            UserSeeder::class,
            CourseSeeder::class,
            CourseModuleSeeder::class,
            LessonSeeder::class,
            MaterialSeeder::class,
            QuizSeeder::class,
            QuizQuestionSeeder::class,
            EnrollmentSeeder::class,
            LiveTrainingSeeder::class,
            LiveTrainingRegistrationSeeder::class,
            PaymentSeeder::class,
            InvoiceSeeder::class,
            CertificateSeeder::class,
        ]);

        // Seed "The New Nigerian Tax Law 2026" course
        $this->call(NigerianTaxLaw2026Seeder::class);

        $this->command->info('Database seeding completed successfully!');
        $this->command->info('Test users created:');
        $this->command->info('- admin@example.com / password123 (Admin)');
        $this->command->info('- instructor@example.com / password123 (Instructor)');
        $this->command->info('- student@example.com / password123 (Student)');
        $this->command->info('- premium@example.com / password123 (Student)');
        $this->command->info('- super@admin.com / !12345678 (Super Admin)');
    }
}
