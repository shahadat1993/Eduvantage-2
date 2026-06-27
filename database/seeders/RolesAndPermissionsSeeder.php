<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // ১. স্প্যাটির পারমিশন ক্যাশ ক্লিয়ার করা (এরর এড়ানোর জন্য)
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // ২. তোমার রাউট ফাইলে থাকা সব পারমিশনের লিস্ট ডিফাইন করো
        $permissions = [
            'view users', 'create users', 'edit users', 'delete users',
            'view roles', 'create roles', 'edit roles', 'delete roles',
            'view categories', 'create categories', 'edit categories', 'delete categories',
            'view courses', 'create courses', 'edit courses', 'delete courses',
            'view modules', 'create modules', 'edit modules', 'delete modules',
            'view videos', 'create videos', 'edit videos', 'delete videos',
            'view banners', 'create banners', 'edit banners', 'delete banners',
            'view footer', 'view payments', 'view reviews', 'view reports', 'view settings'
        ];

        // পারমিশনগুলো লুপ চালিয়ে ডাটাবেজে ক্রিয়েট করো (যদি অলরেডি না থাকে)
        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        // ৩. তোমার রাউট ফাইলে থাকা সব রোলের লিস্ট ডিফাইন করো
        $roles = ['superadmin', 'admin', 'instructor', 'moderator'];

        foreach ($roles as $roleName) {
            Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);
        }

        // ৪. অন্যান্য রোলগুলোকে স্পেসিফিক কিছু পারমিশন দাও (অপশনাল কিন্তু প্রফেশনাল)
        // অ্যাডমিন সব পারমিশন পাবে
        $adminRole = Role::where('name', 'admin')->first();
        $adminRole->givePermissionTo(Permission::all());

        // ইনস্ট্রাক্টর শুধু কোর্স, মডিউল আর ভিডিও ম্যানেজ করতে পারবে
        $instructorRole = Role::where('name', 'instructor')->first();
        $instructorRole->givePermissionTo([
            'view courses', 'create courses', 'edit courses', 'delete courses',
            'view modules', 'create modules', 'edit modules', 'delete modules',
            'view videos', 'create videos', 'edit videos', 'delete videos'
        ]);

        // ৫. তোমার নিজের অ্যাকাউন্টকে খুঁজে সুপারঅ্যাডমিন রোল দেওয়া
        $user = User::where('email', 's0735949@gmail.com')->first();
        if ($user) {
            $user->assignRole('superadmin');
            $this->command->info('সাকসেস: s0735949@gmail.com ইউজারকে সুপারঅ্যাডমিন রোল দেওয়া হয়েছে!');
        } else {
            $this->command->warn('সতর্কতা: s0735949@gmail.com ইমেইলের কোনো ইউজার ডাটাবেজে পাওয়া যায়নি। আগে রেজিস্টার করো!');
        }
    }
}
