<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Laravel\Socialite\Facades\Socialite;
use Spatie\Permission\Models\Role;

class SocialLoginController extends Controller
{
    private array $allowed = ['google', 'github'];

    public function redirect(string $provider)
    {
        abort_unless(in_array($provider, $this->allowed), 404);

        // stateless() avoids session-state mismatch (the #1 cause of 401 errors
        // with Socialite when cookies/session domain don't match exactly,
        // e.g. localhost vs 127.0.0.1, or behind a proxy)
        return Socialite::driver($provider)->stateless()->redirect();
    }

    public function callback(string $provider)
    {
        abort_unless(in_array($provider, $this->allowed), 404);

        try {
            $socialUser = Socialite::driver($provider)->stateless()->user();
        } catch (\Exception $e) {
            Log::error("Social login ({$provider}) failed: " . $e->getMessage());
            return redirect()->route('login')
                ->with('error', "We couldn't sign you in with " . ucfirst($provider) . ". Please check your app credentials in .env or try again.");
        }

        if (!$socialUser->getEmail()) {
            return redirect()->route('login')
                ->with('error', ucfirst($provider) . ' did not share an email address. Please use email/password registration instead.');
        }

        $email = trim(strtolower($socialUser->getEmail()));

        // Find by provider+id first, then fallback to matching email (account linking)
        $user = User::where('provider', $provider)
            ->where('provider_id', $socialUser->getId())
            ->first();

        if (!$user) {
            $user = User::where('email', $email)->first();
        }

        if (!$user) {
            // Make sure 'student' role exists (defensive — in case seeder hasn't run)
            if (!Role::where('name', 'student')->where('guard_name', 'web')->exists()) {
                Role::create(['name' => 'student', 'guard_name' => 'web']);
            }

            $user = User::create([
                'name'              => $socialUser->getName() ?: ($socialUser->getNickname() ?: 'User'),
                'email'             => $email,
                'avatar'            => $socialUser->getAvatar(),
                'provider'          => $provider,
                'provider_id'       => $socialUser->getId(),
                'email_verified_at' => now(),
                'is_active'         => true,
            ]);

            $user->assignRole('student');
        } else {
            // Link this provider to the existing account + refresh avatar
            $user->update([
                'provider'    => $provider,
                'provider_id' => $socialUser->getId(),
                'avatar'      => $socialUser->getAvatar() ?: $user->avatar,
            ]);
        }

        if (!$user->is_active) {
            return redirect()->route('login')->with('error', 'Your account has been suspended. Please contact support.');
        }

        Auth::login($user, true);

        if ($user->hasAnyRole(['super-admin', 'admin', 'instructor', 'moderator'])) {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('student.dashboard')->with('success', 'Welcome, ' . $user->name . '!');
    }
}
