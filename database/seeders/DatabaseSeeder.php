<?php

namespace Database\Seeders;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\FooterLink;
use App\Models\FooterSection;
use App\Models\Module;
use App\Models\Payment;
use App\Models\Review;
use App\Models\Setting;
use App\Models\User;
use App\Models\Video;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedPermissionsAndRoles();
        $this->seedUsers();
        $this->seedCategories();
        $this->seedCourses();
        $this->seedBanners();
        $this->seedFooter();
        $this->seedSettings();
        $this->seedEnrollmentsAndReviews();
        $this->printSummary();
    }

    // ═══════════════════════════════════════════════════════════════
    private function seedPermissionsAndRoles(): void
    {
        // IMPORTANT: clear Spatie's permission cache before seeding,
        // otherwise stale cached roles/permissions cause "role not found"
        // type errors after a fresh migrate.
        app(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            'view dashboard',
            'view users', 'create users', 'edit users', 'delete users',
            'view roles', 'create roles', 'edit roles', 'delete roles',
            'view courses', 'create courses', 'edit courses', 'delete courses', 'publish courses',
            'view categories', 'create categories', 'edit categories', 'delete categories',
            'view modules', 'create modules', 'edit modules', 'delete modules',
            'view videos', 'create videos', 'edit videos', 'delete videos',
            'view banners', 'create banners', 'edit banners', 'delete banners',
            'view footer', 'create footer', 'edit footer', 'delete footer',
            'view payments', 'refund payments',
            'view reviews', 'approve reviews', 'delete reviews',
            'view settings', 'edit settings',
            'view reports',
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'web']);
        }

        // Always create ALL five roles up front — this is the #1 cause of
        // "role student/instructor not found" errors seen after partial seeds.
        $roleNames = ['super-admin', 'admin', 'instructor', 'student', 'moderator'];
        $roles = [];
        foreach ($roleNames as $name) {
            $roles[$name] = Role::firstOrCreate(['name' => $name, 'guard_name' => 'web']);
        }

        $roles['super-admin']->syncPermissions(Permission::all());

        $roles['admin']->syncPermissions([
            'view dashboard', 'view users', 'create users', 'edit users',
            'view courses', 'create courses', 'edit courses', 'delete courses', 'publish courses',
            'view categories', 'create categories', 'edit categories', 'delete categories',
            'view modules', 'create modules', 'edit modules', 'delete modules',
            'view videos', 'create videos', 'edit videos', 'delete videos',
            'view banners', 'create banners', 'edit banners', 'delete banners',
            'view footer', 'create footer', 'edit footer', 'delete footer',
            'view payments', 'view reviews', 'approve reviews', 'delete reviews',
            'view settings', 'view reports',
        ]);

        $roles['instructor']->syncPermissions([
            'view dashboard',
            'view courses', 'create courses', 'edit courses',
            'view modules', 'create modules', 'edit modules', 'delete modules',
            'view videos', 'create videos', 'edit videos', 'delete videos',
            'view reports',
        ]);

        $roles['moderator']->syncPermissions([
            'view dashboard', 'view courses', 'view users',
            'view reviews', 'approve reviews', 'delete reviews',
        ]);

        $roles['student']->syncPermissions(['view dashboard']);

        // Clear cache again after assigning, so the very next request sees fresh data
        app(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
    }

    // ═══════════════════════════════════════════════════════════════
    private function seedUsers(): void
    {
        $users = [
            ['name' => 'Super Admin',    'email' => 'superadmin@learnify.com', 'role' => 'super-admin'],
            ['name' => 'Admin User',     'email' => 'admin@learnify.com',      'role' => 'admin'],
            ['name' => 'John Instructor','email' => 'instructor@learnify.com', 'role' => 'instructor', 'is_instructor' => true, 'bio' => 'Senior Full-Stack Developer with 10+ years of industry experience. Passionate about teaching Laravel, React, and modern web development.'],
            ['name' => 'Sarah Khan',     'email' => 'sarah.instructor@learnify.com', 'role' => 'instructor', 'is_instructor' => true, 'bio' => 'Data Scientist & ML Engineer. Loves making complex topics simple and practical.'],
            ['name' => 'Test Student',   'email' => 'student@learnify.com',    'role' => 'student'],
            ['name' => 'Rafiq Ahmed',    'email' => 'rafiq@learnify.com',      'role' => 'student'],
            ['name' => 'Nusrat Jahan',   'email' => 'nusrat@learnify.com',     'role' => 'student'],
        ];

        foreach ($users as $u) {
            $user = User::firstOrCreate(
                ['email' => $u['email']],
                [
                    'name'              => $u['name'],
                    'password'          => Hash::make('password'),
                    'email_verified_at' => now(),
                    'is_active'         => true,
                    'is_instructor'     => $u['is_instructor'] ?? false,
                    'bio'               => $u['bio'] ?? null,
                ]
            );
            // syncRoles is idempotent — safe even if user already existed with a role
            $user->syncRoles([$u['role']]);
        }
    }

    // ═══════════════════════════════════════════════════════════════
    private function seedCategories(): void
    {
        $cats = [
            ['name' => 'Web Development',  'slug' => 'web-development',  'icon' => 'bx bx-code-alt',      'color' => '#696cff'],
            ['name' => 'Mobile Apps',       'slug' => 'mobile-apps',      'icon' => 'bx bx-mobile-alt',    'color' => '#03c3ec'],
            ['name' => 'Data Science',      'slug' => 'data-science',     'icon' => 'bx bx-bar-chart-alt', 'color' => '#71dd37'],
            ['name' => 'UI/UX Design',      'slug' => 'ui-ux-design',     'icon' => 'bx bx-palette',       'color' => '#ff3e1d'],
            ['name' => 'Cyber Security',    'slug' => 'cyber-security',   'icon' => 'bx bx-shield-alt',    'color' => '#ffab00'],
            ['name' => 'DevOps & Cloud',    'slug' => 'devops-cloud',     'icon' => 'bx bx-cloud',         'color' => '#20c997'],
            ['name' => 'Machine Learning',  'slug' => 'machine-learning', 'icon' => 'bx bx-brain',         'color' => '#8592a3'],
            ['name' => 'Business',          'slug' => 'business',         'icon' => 'bx bx-briefcase',     'color' => '#e83e8c'],
        ];

        foreach ($cats as $i => $cat) {
            Category::firstOrCreate(
                ['slug' => $cat['slug']],
                array_merge($cat, ['is_active' => true, 'is_featured' => true, 'order' => $i + 1])
            );
        }
    }

    // ═══════════════════════════════════════════════════════════════
    private function seedCourses(): void
    {
        if (Course::count() > 0) return; // don't duplicate on re-seed

        $instructor1 = User::where('email', 'instructor@learnify.com')->first();
        $instructor2 = User::where('email', 'sarah.instructor@learnify.com')->first();

        $courseDefs = [
            [
                'title' => 'Complete Laravel 11 — From Beginner to Advanced',
                'cat' => 'web-development', 'instructor' => $instructor1,
                'price' => 4999, 'discount' => 1999, 'level' => 'all_levels', 'featured' => true,
                'short' => 'Master Laravel 11 with real-world projects. Build APIs, e-commerce platforms, and more.',
                'lectures' => 8,
            ],
            [
                'title' => 'React JS Complete Bootcamp 2024',
                'cat' => 'web-development', 'instructor' => $instructor1,
                'price' => 3499, 'discount' => 1499, 'level' => 'beginner', 'featured' => true,
                'short' => 'Build modern, fast web applications with React, Hooks, and Redux.',
                'lectures' => 6,
            ],
            [
                'title' => 'Python Data Science Bootcamp',
                'cat' => 'data-science', 'instructor' => $instructor2,
                'price' => 3999, 'discount' => 1499, 'level' => 'beginner', 'featured' => true,
                'short' => 'Complete data science with Python, Pandas, NumPy, and Machine Learning.',
                'lectures' => 6,
            ],
            [
                'title' => 'Flutter Mobile App Development',
                'cat' => 'mobile-apps', 'instructor' => $instructor1,
                'price' => 2999, 'discount' => null, 'level' => 'intermediate', 'featured' => false,
                'short' => 'Build beautiful cross-platform mobile apps with Flutter and Dart.',
                'lectures' => 5,
            ],
            [
                'title' => 'UI/UX Design Masterclass with Figma',
                'cat' => 'ui-ux-design', 'instructor' => $instructor2,
                'price' => 0, 'discount' => null, 'level' => 'beginner', 'featured' => false, 'free' => true,
                'short' => 'Learn modern UI/UX design principles and master Figma from scratch.',
                'lectures' => 4,
            ],
            [
                'title' => 'Ethical Hacking & Cyber Security Fundamentals',
                'cat' => 'cyber-security', 'instructor' => $instructor1,
                'price' => 5999, 'discount' => 2999, 'level' => 'advanced', 'featured' => true,
                'short' => 'Learn penetration testing, network security, and ethical hacking techniques.',
                'lectures' => 5,
            ],
        ];

        foreach ($courseDefs as $def) {
            $category = Category::where('slug', $def['cat'])->first();

            $course = Course::create([
                'title'             => $def['title'],
                'slug'              => Str::slug($def['title']),
                'short_description' => $def['short'],
                'description'       => "<p>{$def['short']}</p><p>This comprehensive course is designed to take you from fundamentals to advanced concepts through hands-on projects and real-world examples.</p>",
                'category_id'       => $category->id,
                'instructor_id'     => $def['instructor']->id,
                'price'             => $def['price'],
                'discount_price'    => $def['discount'] ?? null,
                'level'             => $def['level'],
                'language'          => 'Bengali',
                'status'            => 'published',
                'is_free'           => $def['free'] ?? false,
                'is_featured'       => $def['featured'],
                'certificate'       => true,
                'requirements'      => ['A computer with internet access', 'Willingness to learn', 'No prior experience required'],
                'what_you_learn'    => ['Build real-world projects from scratch', 'Master industry-standard tools and workflows', 'Understand core concepts deeply', 'Prepare for a professional career'],
                'tags'              => [strtolower(str_replace(' ', '-', $def['cat']))],
                'rating'            => round(rand(40, 50) / 10, 1),
                'reviews_count'     => 0,
                'enrolled_count'    => 0,
            ]);

            // Create modules + videos for each course
            for ($m = 1; $m <= 3; $m++) {
                $module = Module::create([
                    'course_id'   => $course->id,
                    'title'       => "Module {$m}: " . ['Getting Started', 'Core Concepts', 'Advanced Topics'][$m - 1],
                    'description' => 'Comprehensive lessons covering essential topics.',
                    'order'       => $m,
                ]);

                $videosPerModule = max(1, intdiv($def['lectures'], 3));
                for ($v = 1; $v <= $videosPerModule; $v++) {
                    Video::create([
                        'module_id'        => $module->id,
                        'course_id'        => $course->id,
                        'title'            => "Lesson {$v}: " . ['Introduction', 'Setup & Installation', 'Building the Foundation', 'Hands-on Practice', 'Best Practices'][($v - 1) % 5],
                        'video_type'       => 'youtube',
                        'youtube_id'       => 'dQw4w9WgXcQ', // placeholder — replace via admin panel
                        'duration_seconds' => rand(300, 1200),
                        'order'            => $v,
                        'is_preview'       => $m === 1 && $v === 1, // first video of first module is free preview
                        'is_active'        => true,
                    ]);
                }

                $module->update([
                    'lessons_count'    => $module->videos()->count(),
                    'duration_minutes' => intdiv((int) $module->videos()->sum('duration_seconds'), 60),
                ]);
            }

            $course->update([
                'total_lectures'   => $course->videos()->count(),
                'duration_minutes' => intdiv((int) $course->videos()->sum('duration_seconds'), 60),
            ]);
        }
    }

    // ═══════════════════════════════════════════════════════════════
    private function seedBanners(): void
    {
        if (Banner::count() > 0) return;

        Banner::insert([
            [
                'title' => 'Learn Without Limits', 'subtitle' => '#1 Online Learning Platform',
                'description' => 'Access 500+ courses taught by expert instructors. Start your learning journey today.',
                'button_text' => 'Explore Courses', 'button_link' => '/courses', 'button_color' => '#696cff',
                'type' => 'hero', 'background_color' => '#f5f4ff', 'text_color' => '#2b2d42',
                'is_active' => 1, 'order' => 1, 'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'title' => 'New Courses Available!', 'subtitle' => 'Just Launched',
                'description' => 'Check out our latest Data Science and AI courses.',
                'button_text' => 'See New Courses', 'button_link' => '/courses?sort=newest', 'button_color' => '#03c3ec',
                'type' => 'side', 'background_color' => '#e8f8fd', 'text_color' => '#2b2d42',
                'is_active' => 1, 'order' => 1, 'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'title' => '50% OFF Today Only!', 'subtitle' => 'Flash Sale',
                'description' => 'Grab premium courses at half price. Limited time offer!',
                'button_text' => 'Claim Offer', 'button_link' => '/courses', 'button_color' => '#ff3e1d',
                'type' => 'promo_1', 'background_color' => '#fff5f5', 'text_color' => '#2b2d42',
                'is_active' => 1, 'order' => 1, 'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'title' => 'Become a Pro Developer', 'subtitle' => 'Career Track',
                'description' => 'Full-stack development career path with industry mentorship.',
                'button_text' => 'Start Track', 'button_link' => '/courses?category=web-development', 'button_color' => '#71dd37',
                'type' => 'promo_2', 'background_color' => '#f0fbf0', 'text_color' => '#2b2d42',
                'is_active' => 1, 'order' => 1, 'created_at' => now(), 'updated_at' => now(),
            ],
        ]);
    }

    // ═══════════════════════════════════════════════════════════════
    private function seedFooter(): void
    {
        if (FooterSection::count() > 0) return;

        $s1 = FooterSection::create(['title' => 'Quick Links', 'order' => 1, 'is_active' => true]);
        FooterLink::insert([
            ['footer_section_id' => $s1->id, 'label' => 'Home',        'url' => '/',          'order' => 1, 'is_active' => 1, 'open_new_tab' => 0, 'created_at' => now(), 'updated_at' => now()],
            ['footer_section_id' => $s1->id, 'label' => 'All Courses', 'url' => '/courses',   'order' => 2, 'is_active' => 1, 'open_new_tab' => 0, 'created_at' => now(), 'updated_at' => now()],
            ['footer_section_id' => $s1->id, 'label' => 'Instructors', 'url' => '/instructors','order'=> 3, 'is_active' => 1, 'open_new_tab' => 0, 'created_at' => now(), 'updated_at' => now()],
        ]);

        $s2 = FooterSection::create(['title' => 'Categories', 'order' => 2, 'is_active' => true]);
        FooterLink::insert([
            ['footer_section_id' => $s2->id, 'label' => 'Web Development', 'url' => '/category/web-development', 'order' => 1, 'is_active' => 1, 'open_new_tab' => 0, 'created_at' => now(), 'updated_at' => now()],
            ['footer_section_id' => $s2->id, 'label' => 'Data Science',    'url' => '/category/data-science',    'order' => 2, 'is_active' => 1, 'open_new_tab' => 0, 'created_at' => now(), 'updated_at' => now()],
            ['footer_section_id' => $s2->id, 'label' => 'UI/UX Design',    'url' => '/category/ui-ux-design',    'order' => 3, 'is_active' => 1, 'open_new_tab' => 0, 'created_at' => now(), 'updated_at' => now()],
        ]);

        $s3 = FooterSection::create(['title' => 'Support', 'order' => 3, 'is_active' => true]);
        FooterLink::insert([
            ['footer_section_id' => $s3->id, 'label' => 'Help Center',      'url' => '/help',    'order' => 1, 'is_active' => 1, 'open_new_tab' => 0, 'created_at' => now(), 'updated_at' => now()],
            ['footer_section_id' => $s3->id, 'label' => 'Privacy Policy',   'url' => '/privacy', 'order' => 2, 'is_active' => 1, 'open_new_tab' => 0, 'created_at' => now(), 'updated_at' => now()],
            ['footer_section_id' => $s3->id, 'label' => 'Terms of Service', 'url' => '/terms',   'order' => 3, 'is_active' => 1, 'open_new_tab' => 0, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    // ═══════════════════════════════════════════════════════════════
    private function seedSettings(): void
    {
        $defaults = [
            ['site_name',       'Learnify',                                        'general'],
            ['site_tagline',    'Learn Without Limits',                            'general'],
            ['site_email',      'info@learnify.com',                               'general'],
            ['site_phone',      '+880 1700 000000',                                'general'],
            ['site_address',    'Dhaka, Bangladesh',                               'general'],
            ['allow_registration',   '1',                                          'general'],
            ['show_instructor_page', '1',                                          'general'],
            ['maintenance_mode',     '0',                                          'general'],
            ['maintenance_message', "We'll be back soon! We're performing scheduled maintenance.", 'general'],
            ['seo_title',       'Learnify — Learn Without Limits',                'seo'],
            ['seo_description', 'Access 500+ expert-led courses online. Start your learning journey today.', 'seo'],
            ['seo_keywords',    'online courses, learn programming, lms bangladesh, elearning', 'seo'],
            ['seo_index',       '1',                                               'seo'],
            ['currency',        'BDT',                                             'payment'],
            ['currency_symbol', '৳',                                               'payment'],
            ['stripe_enabled',  '1',                                               'payment'],
            ['bkash_enabled',   '1',                                               'payment'],
            ['nagad_enabled',   '1',                                               'payment'],
            ['bkash_number',    '01700000000',                                     'payment'],
            ['nagad_number',    '01700000000',                                     'payment'],
            ['facebook_url',    'https://facebook.com',                            'social'],
            ['twitter_url',     'https://twitter.com',                             'social'],
            ['youtube_url',     'https://youtube.com',                             'social'],
            ['linkedin_url',    'https://linkedin.com',                            'social'],
            ['footer_tagline',  'The best platform to learn new skills online.',   'footer'],
        ];

        foreach ($defaults as [$key, $value, $group]) {
            Setting::firstOrCreate(['key' => $key], ['value' => $value, 'group' => $group]);
        }
    }

    // ═══════════════════════════════════════════════════════════════
    private function seedEnrollmentsAndReviews(): void
    {
        if (Enrollment::count() > 0) return;

        $students = User::role('student')->get();
        $courses  = Course::all();

        if ($students->isEmpty() || $courses->isEmpty()) return;

        foreach ($students as $student) {
            // Each student enrolls in 1-3 random courses
            $randomCourses = $courses->random(min(3, $courses->count()));

            foreach ($randomCourses as $course) {
                $payment = Payment::create([
                    'user_id'        => $student->id,
                    'course_id'      => $course->id,
                    'transaction_id' => 'SEED-' . strtoupper(Str::random(10)),
                    'payment_method' => $course->is_free ? 'free' : 'stripe',
                    'amount'         => $course->effective_price,
                    'currency'       => 'BDT',
                    'status'         => 'completed',
                ]);

                $progress = rand(0, 100);

                Enrollment::create([
                    'user_id'          => $student->id,
                    'course_id'        => $course->id,
                    'payment_id'       => $payment->id,
                    'amount_paid'      => $course->effective_price,
                    'status'           => 'active',
                    'progress_percent' => $progress,
                    'enrolled_at'      => now()->subDays(rand(1, 60)),
                    'completed_at'     => $progress >= 100 ? now()->subDays(rand(0, 10)) : null,
                ]);

                $course->increment('enrolled_count');

                // ~60% chance of leaving a review
                if (rand(1, 10) <= 6) {
                    $comments = [
                        'Excellent course! Learned so much in a short time.',
                        'Great explanations, very easy to follow along.',
                        'This course exceeded my expectations. Highly recommended!',
                        'Good content but could use more practical examples.',
                        'Perfect for beginners. The instructor explains everything clearly.',
                    ];
                    Review::create([
                        'user_id'     => $student->id,
                        'course_id'   => $course->id,
                        'rating'      => rand(4, 5),
                        'comment'     => $comments[array_rand($comments)],
                        'is_approved' => true,
                    ]);
                }
            }
        }

        // Recalculate rating + review counts per course based on actual seeded reviews
        foreach (Course::all() as $course) {
            $reviews = Review::where('course_id', $course->id)->where('is_approved', true);
            $count   = $reviews->count();
            $avg     = $count > 0 ? $reviews->avg('rating') : 0;
            $course->update([
                'reviews_count' => $count,
                'rating'        => round($avg, 1),
            ]);
        }
    }

    // ═══════════════════════════════════════════════════════════════
    private function printSummary(): void
    {
        $this->command->info('');
        $this->command->info('✅  Database seeded successfully!');
        $this->command->table(
            ['Role', 'Email', 'Password'],
            [
                ['Super Admin', 'superadmin@learnify.com',        'password'],
                ['Admin',       'admin@learnify.com',             'password'],
                ['Instructor',  'instructor@learnify.com',        'password'],
                ['Instructor',  'sarah.instructor@learnify.com',  'password'],
                ['Student',     'student@learnify.com',           'password'],
                ['Student',     'rafiq@learnify.com',             'password'],
                ['Student',     'nusrat@learnify.com',            'password'],
            ]
        );
        $this->command->info('📚  ' . Course::count() . ' courses, ' . Module::count() . ' modules, ' . Video::count() . ' videos seeded.');
        $this->command->info('🎓  ' . Enrollment::count() . ' enrollments, ' . Review::count() . ' reviews seeded.');
    }
}
