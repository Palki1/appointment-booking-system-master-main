<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Setting;
use App\Models\Employee;
use App\Models\Category;
use App\Models\Service;
use App\Models\Appointment;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Clear existing data to avoid duplicates if re-running
        Schema::disableForeignKeyConstraints();
        Appointment::truncate();
        Employee::truncate();
        Service::truncate();
        Category::truncate();
        Setting::truncate();
        User::truncate();
        Role::truncate();
        Permission::truncate();
        Schema::enableForeignKeyConstraints();

        // Check if the settings table exists and is empty before seeding
        if (Schema::hasTable('settings')) {
            Setting::factory()->create();
        }

        // Check if the users table exists and is empty before creating user, permissions, and roles
        if (Schema::hasTable('users')) {
            $admin = $this->createInitialUserWithPermissions();
            $this->createCategoriesAndServices($admin);
        }
    }

    protected function createInitialUserWithPermissions()
    {
        // Define permissions list
        $permissions = [
            // Permission Management
            'permissions.view',
            'permissions.create',
            'permissions.edit',
            'permissions.delete',

            // User Management
            'users.view',
            'users.create',
            'users.edit',
            'users.delete',

            // Appointment Management
            'appointments.view',
            'appointments.create',
            'appointments.edit',
            'appointments.delete',

            // Category Management
            'categories.view',
            'categories.create',
            'categories.edit',
            'categories.delete',

            // Service Management
            'services.view',
            'services.create',
            'services.edit',
            'services.delete',

            // Settings
            'settings.edit'
        ];

        // Create each permission if it doesn't exist
        foreach ($permissions as $permissionName) {
            Permission::firstOrCreate(['name' => $permissionName]);
        }

        // Create roles if they do not exist
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $moderatorRole = Role::firstOrCreate(['name' => 'moderator']);
        $employeeRole = Role::firstOrCreate(['name' => 'employee']);
        $subscriberRole = Role::firstOrCreate(['name' => 'subscriber']);

        // Assign all permissions to the 'admin' role
        $adminRole->syncPermissions(Permission::all());

        // Create the initial admin user
        $user = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'phone' => '1234567890',
            'status' => 1,
            'email_verified_at' => now(),
            'password' => Hash::make('admin123'),
        ]);

        // Assign specific permissions to the 'moderator' role
        $moderatorPermissions = [
            'appointments.view',
            'appointments.create',
            'appointments.edit',
            'appointments.delete',

            'categories.view',
            'categories.create',
            'categories.edit',
            'categories.delete',

            'services.view',
            'services.create',
            'services.edit',
            'services.delete',
        ];

        $moderatorRole->syncPermissions(Permission::whereIn('name', $moderatorPermissions)->get());

        // Assign the 'admin' role to the user
        $user->assignRole($adminRole);



         // Create admin as employee with additional details
        $employee = Employee::create([
            'user_id' => $user->id,
            'days' => [
                "monday" => ["06:00-22:00"],
                "tuesday" => ["06:00-15:00", "16:00-22:00"],
                "wednesday" => ["09:00-12:00", "14:00-23:00"],
                "thursday" => ["09:00-20:00"],
                "friday" => ["06:00-17:00"],
                "saturday" => ["05:00-18:00"]
            ],
            'slot_duration' => 30
        ]);

        return $user;
    }

    protected function createCategoriesAndServices(User $user)
    {
        // Create categories
        $categories = [
            [
                'title' => 'Astrology',
                'slug' => 'astrology',
                'body' => 'Get insights into your future with our expert astrologers.',
                'image' => 'https://images.unsplash.com/photo-1532968961962-8a0cb3a2d4c5?auto=format&fit=crop&q=80&w=400'
            ],
            [
                'title' => 'Dentist',
                'slug' => 'dentist',
                'body' => 'Professional dental care for your perfect smile.',
                'image' => 'https://images.unsplash.com/photo-1606811841689-23dfddce3e95?auto=format&fit=crop&q=80&w=400'
            ],
            [
                'title' => 'Skin Specialist',
                'slug' => 'skin-specialist',
                'body' => 'Expert care for all your dermatological needs.',
                'image' => 'https://images.unsplash.com/photo-1559599141-3816a0b36114?auto=format&fit=crop&q=80&w=400'
            ]
        ];

        foreach ($categories as $categoryData) {
            $category = Category::create($categoryData);

            $services = [];
            // Create 2 services for each category
            switch ($category->title) {
                case 'Astrology':
                    $services = [
                        [
                            'title' => 'Birth Chart Reading',
                            'slug' => 'birth-chart-reading',
                            'price' => 999,
                            'excerpt' => 'Detailed analysis of your natal chart for life insights.',
                            'image' => 'https://images.unsplash.com/photo-1515942400420-2b98fed1f515?auto=format&fit=crop&q=80&w=400'
                        ],
                        [
                            'title' => 'Love Compatibility',
                            'slug' => 'love-compatibility',
                            'price' => 699,
                            'excerpt' => 'Understand your relationship dynamics through astrology.',
                            'image' => 'https://images.unsplash.com/photo-1544027993-37dbfe43562a?auto=format&fit=crop&q=80&w=400'
                        ]
                    ];
                    break;

                case 'Dentist':
                    $services = [
                        [
                            'title' => 'Teeth Cleaning',
                            'slug' => 'teeth-cleaning',
                            'price' => 750,
                            'excerpt' => 'Professional cleaning to maintain oral health.',
                            'image' => 'https://images.unsplash.com/photo-1598256989800-fe5f95da9787?auto=format&fit=crop&q=80&w=400'
                        ],
                        [
                            'title' => 'Dental Implants',
                            'slug' => 'dental-implants',
                            'price' => 1500,
                            'excerpt' => 'Restore your smile with permanent tooth replacements.',
                            'image' => 'https://images.unsplash.com/photo-1593054941611-6169994f71a7?auto=format&fit=crop&q=80&w=400'
                        ]
                    ];
                    break;

                case 'Skin Specialist':
                    $services = [
                        [
                            'title' => 'Acne Treatment',
                            'slug' => 'acne-treatment',
                            'price' => 3500,
                            'excerpt' => 'Customized solutions for clear, healthy skin.',
                            'image' => 'https://images.unsplash.com/photo-1512290923902-8a9f81dc236c?auto=format&fit=crop&q=80&w=400'
                        ],
                        [
                            'title' => 'Anti-Aging Facial',
                            'slug' => 'anti-aging-facial',
                            'price' => 200,
                            'excerpt' => 'Rejuvenate your skin and reduce signs of aging.',
                            'image' => 'https://images.unsplash.com/photo-1570172619644-dfd03ed5d881?auto=format&fit=crop&q=80&w=400'
                        ]
                    ];
                    break;
            }

            foreach ($services as $serviceData) {
                $service = Service::create([
                    'title' => $serviceData['title'],
                    'slug' => $serviceData['slug'],
                    'price' => $serviceData['price'],
                    'excerpt' => $serviceData['excerpt'],
                    'image' => $serviceData['image'] ?? null,
                    'category_id' => $category->id
                ]);

                // Attach all services to the employee (admin)
                if ($user->employee) {
                    $user->employee->services()->attach($service->id);
                }
            }
        }
    }
}
