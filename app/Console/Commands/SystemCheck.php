<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class SystemCheck extends Command
{
    protected $signature = 'learnify:check';
    protected $description = 'Run a full diagnostic check on the Learnify installation';

    public function handle()
    {
        $this->info('');
        $this->info('🔍  Running Learnify System Check...');
        $this->info('═══════════════════════════════════════');

        $allOk = true;
        $allOk &= $this->checkDatabase();
        $allOk &= $this->checkRoles();
        $allOk &= $this->checkSuperAdmin();
        $allOk &= $this->checkUploadDirs();
        $allOk &= $this->checkEnvKeys();
        $allOk &= $this->checkStorageLink();

        $this->info('');
        if ($allOk) {
            $this->info('✅  All checks passed! Your installation looks healthy.');
        } else {
            $this->warn('⚠️   Some checks failed — see messages above to fix them.');
        }
        $this->info('');

        return $allOk ? 0 : 1;
    }

    private function checkDatabase(): bool
    {
        try {
            DB::connection()->getPdo();
            $this->info('✓ Database connection OK (' . DB::connection()->getDatabaseName() . ')');
            return true;
        } catch (\Exception $e) {
            $this->error('✗ Database connection FAILED: ' . $e->getMessage());
            $this->line('  → Check DB_HOST, DB_DATABASE, DB_USERNAME, DB_PASSWORD in .env');
            return false;
        }
    }

    private function checkRoles(): bool
    {
        $required = ['super-admin', 'admin', 'instructor', 'student', 'moderator'];
        $missing  = [];

        foreach ($required as $role) {
            if (!Role::where('name', $role)->where('guard_name', 'web')->exists()) {
                $missing[] = $role;
            }
        }

        if (empty($missing)) {
            $this->info('✓ All 5 roles exist (super-admin, admin, instructor, student, moderator)');
            return true;
        }

        $this->error('✗ Missing roles: ' . implode(', ', $missing));
        $this->line('  → Run: php artisan db:seed');
        return false;
    }

    private function checkSuperAdmin(): bool
    {
        $admin = User::where('email', 'superadmin@learnify.com')->first();

        if (!$admin) {
            $this->error('✗ Super admin user does not exist!');
            $this->line('  → Run: php artisan db:seed');
            return false;
        }

        if (!Hash::check('password', $admin->password)) {
            $this->error('✗ Super admin password hash does not match "password"');
            $this->line('  → Run: php artisan db:seed --class=DatabaseSeeder --force');
            return false;
        }

        if (!$admin->is_active) {
            $this->error('✗ Super admin account is marked inactive!');
            return false;
        }

        if (!$admin->hasRole('super-admin')) {
            $this->error('✗ Super admin user exists but has NO role assigned!');
            $this->line('  → This is the #1 cause of "invalid credentials"-looking issues');
            $this->line('  → Run: php artisan tinker then: User::where(\'email\',\'superadmin@learnify.com\')->first()->assignRole(\'super-admin\')');
            return false;
        }

        $this->info('✓ Super admin exists, password OK, role assigned correctly');
        $this->line('  → Login: superadmin@learnify.com / password');
        return true;
    }

    private function checkUploadDirs(): bool
    {
        $dirs = ['videos', 'thumbnails', 'banners', 'profiles', 'categories', 'settings'];
        $allOk = true;

        foreach ($dirs as $dir) {
            $path = public_path('uploads/' . $dir);
            if (!is_dir($path)) {
                @mkdir($path, 0775, true);
            }
            if (!is_writable($path)) {
                $this->error("✗ public/uploads/{$dir} is NOT writable!");
                $this->line("  → Run: chmod -R 775 public/uploads");
                $allOk = false;
            }
        }

        if ($allOk) {
            $this->info('✓ All upload directories exist and are writable');
        }
        return $allOk;
    }

    private function checkEnvKeys(): bool
    {
        $warnings = [];

        if (empty(config('services.stripe.key')) || config('services.stripe.key') === 'pk_test_your_publishable_key') {
            $warnings[] = 'STRIPE_KEY not configured (card payments will not work)';
        }
        if (empty(config('services.google.client_id'))) {
            $warnings[] = 'GOOGLE_CLIENT_ID not configured (Google login will not work)';
        }
        if (empty(config('services.github.client_id'))) {
            $warnings[] = 'GITHUB_CLIENT_ID not configured (GitHub login will not work)';
        }

        if (empty($warnings)) {
            $this->info('✓ Stripe, Google, GitHub credentials are configured');
            return true;
        }

        foreach ($warnings as $w) {
            $this->warn('⚠ ' . $w);
        }
        $this->line('  → These are optional but required for those specific features');
        return true; // warnings only, not a hard failure
    }

    private function checkStorageLink(): bool
    {
        if (is_dir(public_path('uploads'))) {
            $this->info('✓ public/uploads directory exists (used for all file uploads)');
            return true;
        }
        $this->error('✗ public/uploads directory missing!');
        $this->line('  → Run: mkdir -p public/uploads/{videos,thumbnails,banners,profiles,categories,settings}');
        return false;
    }
}
