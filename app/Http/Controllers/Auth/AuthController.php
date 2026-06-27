<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectAfterLogin();
        }
        return view('auth.login');
    }

    public function showRegister()
    {
        if (Auth::check()) {
            return $this->redirectAfterLogin();
        }
        if (\App\Models\Setting::get('allow_registration', '1') !== '1') {
            return redirect()->route('login')->with('error', 'New registrations are currently closed. Please contact support if you need an account.');
        }
        return view('auth.register');
    }

    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    public function showResetPassword(Request $request, string $token)
    {
        return view('auth.reset-password', ['token' => $token, 'email' => $request->email]);
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        // Normalize email (avoid case-sensitivity issues)
        $credentials['email'] = trim(strtolower($credentials['email']));

        $user = User::where('email', $credentials['email'])->first();

        // Clear, specific error messages instead of generic "invalid credentials"
        if (!$user) {
            return back()
                ->withErrors(['email' => 'No account found with this email address.'])
                ->withInput($request->only('email'));
        }

        if (!$user->password) {
            return back()
                ->withErrors(['email' => 'This account uses social login (Google/GitHub). Please sign in using that method.'])
                ->withInput($request->only('email'));
        }

        if (!Hash::check($credentials['password'], $user->password)) {
            return back()
                ->withErrors(['email' => 'Incorrect password. Please try again.'])
                ->withInput($request->only('email'));
        }

        if (!$user->is_active) {
            return back()
                ->withErrors(['email' => 'Your account has been suspended. Please contact support.'])
                ->withInput($request->only('email'));
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return $this->redirectAfterLogin();
    }

    public function register(Request $request)
    {
        if (\App\Models\Setting::get('allow_registration', '1') !== '1') {
            return redirect()->route('login')->with('error', 'New registrations are currently closed. Please contact support if you need an account.');
        }

        $validated = $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name'              => $validated['name'],
            'email'             => trim(strtolower($validated['email'])),
            'password'          => Hash::make($validated['password']),
            'is_active'         => true,
            'email_verified_at' => now(), // auto-verify; remove if you want email verification flow
        ]);

        // Ensure 'student' role exists before assigning (defensive)
        if (!\Spatie\Permission\Models\Role::where('name', 'student')->exists()) {
            \Spatie\Permission\Models\Role::create(['name' => 'student', 'guard_name' => 'web']);
        }
        $user->assignRole('student');

        event(new Registered($user));
        Auth::login($user);

        return redirect()->route('student.dashboard')->with('success', 'Welcome to Learnify! 🎉');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home');
    }

    public function sendResetLink(Request $request)
    {
        $request->validate(['email' => 'required|email']);
        $status = Password::sendResetLink($request->only('email'));

        return $status === Password::RESET_LINK_SENT
            ? back()->with('status', __($status))
            : back()->withErrors(['email' => __($status)]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token'    => 'required',
            'email'    => 'required|email',
            'password' => 'required|min:8|confirmed',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill(['password' => Hash::make($password)])->setRememberToken(Str::random(60));
                $user->save();
                event(new PasswordReset($user));
            }
        );

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('status', __($status))
            : back()->withErrors(['email' => __($status)]);
    }

    private function redirectAfterLogin()
    {
        $user = Auth::user();
        if ($user->hasAnyRole(['super-admin', 'admin', 'instructor', 'moderator'])) {
            return redirect()->intended(route('admin.dashboard'));
        }
        return redirect()->intended(route('student.dashboard'));
    }
}
