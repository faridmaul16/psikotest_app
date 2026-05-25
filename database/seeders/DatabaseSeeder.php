<?php
// ============================================================
// FILE: database/seeders/DatabaseSeeder.php
// ============================================================

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\TestCategory;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\TestPackage;
use App\Models\TestPackageSection;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── USERS ─────────────────────────────────────────────
        $admin = User::create([
            'name'     => 'Super Administrator',
            'email'    => 'faridmaulana178@gmail.com',
            'password' => Hash::make('maul2030'),
            'role'     => 'super_admin',
            'department' => 'IT',
            'position' => 'System Administrator',
            'is_active' => true,
        ]);

        $hr = User::create([
            'name'     => 'HR Manager',
            'email'    => 'aziz@art-piston.co.id',
            'password' => Hash::make('aziz2026'),
            'role'     => 'hr_admin',
            'department' => 'Human Resources',
            'position' => 'HR Manager',
            'is_active' => true,
        ]);

        $this->command->info('✅ Seeder selesai! Akun:');
        $this->command->info('   Admin : faridmaulana178@gmail.com / maul2030');
        $this->command->info('   HR    : aziz@art-piston.co.id / aziz2026');
    }
}
