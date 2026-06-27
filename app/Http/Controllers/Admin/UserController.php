<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\FileUploadService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with('roles')->withCount('enrollments');

        if ($s = $request->get('search')) {
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")->orWhere('email', 'like', "%{$s}%");
            });
        }
        if ($role = $request->get('role')) {
            $query->role($role);
        }
        if ($request->filled('status')) {
            $query->where('is_active', $request->get('status'));
        }

        $users = $query->latest()->paginate(20)->withQueryString();
        $roles = Role::orderBy('name')->get();

        return view('admin.users.index', compact('users', 'roles'));
    }

    public function create()
    {
        return view('admin.users.create', ['roles' => Role::orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|max:255|unique:users,email',
            'password' => 'required|min:8|confirmed',
            'role'     => 'required|exists:roles,name',
            'phone'    => 'nullable|string|max:20',
            'bio'      => 'nullable|string|max:500',
            'avatar'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $userData = [
            'name'              => $data['name'],
            'email'             => trim(strtolower($data['email'])),
            'password'          => Hash::make($data['password']),
            'phone'             => $data['phone'] ?? null,
            'bio'               => $data['bio'] ?? null,
            'is_active'         => true,
            'email_verified_at' => now(),
            'is_instructor'     => $data['role'] === 'instructor',
        ];

        if ($request->hasFile('avatar')) {
            $userData['avatar'] = FileUploadService::store($request->file('avatar'), 'profiles');
        }

        $user = User::create($userData);
        $user->assignRole($data['role']);

        return redirect()->route('admin.users.index')->with('success', 'User created successfully!');
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', ['user' => $user, 'roles' => Role::orderBy('name')->get()]);
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|min:8|confirmed',
            'role'     => 'required|exists:roles,name',
            'phone'    => 'nullable|string|max:20',
            'bio'      => 'nullable|string|max:500',
            'avatar'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $userData = [
            'name'          => $data['name'],
            'email'         => trim(strtolower($data['email'])),
            'phone'         => $data['phone'] ?? null,
            'bio'           => $data['bio'] ?? null,
            'is_instructor' => $data['role'] === 'instructor',
        ];

        if (!empty($data['password'])) {
            $userData['password'] = Hash::make($data['password']);
        }

        if ($request->hasFile('avatar')) {
            if ($user->avatar && !str_starts_with($user->avatar, 'http')) {
                FileUploadService::delete($user->avatar, 'profiles');
            }
            $userData['avatar'] = FileUploadService::store($request->file('avatar'), 'profiles');
        }

        $user->update($userData);
        $user->syncRoles([$data['role']]);

        return back()->with('success', 'User updated successfully!');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot delete your own account!');
        }
        if ($user->hasRole('super-admin')) {
            return back()->with('error', 'Super admin accounts cannot be deleted!');
        }

        if ($user->avatar && !str_starts_with($user->avatar, 'http')) {
            FileUploadService::delete($user->avatar, 'profiles');
        }

        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'User deleted successfully!');
    }

    public function toggleStatus(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot deactivate your own account!');
        }
        $user->update(['is_active' => !$user->is_active]);
        return back()->with('success', 'User status updated!');
    }
}
