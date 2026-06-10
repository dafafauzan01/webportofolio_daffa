<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB; 
use Illuminate\Support\Facades\Hash; 
use Illuminate\Support\Str;

class UserSeeder extends Seeder {
    public function run(): void {
        // 1. Matikan pengecekan foreign key biar proses hapus data lama lancar jaya
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('users')->truncate();
        DB::table('profiles')->truncate();
        DB::table('skills')->truncate();
        DB::table('experiences')->truncate();
        DB::table('contacts')->truncate();
        DB::table('projects')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // 2. OTOMATIS ISI DATA MENU USERS
        $userId = DB::table('users')->insertGetId([
            'nama' => 'Daffa',
            'email' => 'dafa@gmail.com',
            'pasword' => Hash::make('password123'),
            'remember_token' => Str::random(10),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 3. OTOMATIS ISI DATA MENU PROFILES
        DB::table('profiles')->insert([
            'user_id' => $userId,
            'username' => 'daffa_developer',
            'photo_profile' => 'default.png',
            'short_bio' => 'Administrator Sistem & Fullstack Web Engineer berpengalaman.',
            'professional_vision' => 'Menjadi Full Stack Web Developer Profesional yang andal di industri global.',
            'mission' => 'Membangun ekosistem web yang interaktif, aman, dan berkinerja tinggi.',
            'location' => 'Bandung, Indonesia',
            'date_of_birth' => '2005-08-14',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 4. OTOMATIS ISI DATA MENU SKILLS
        DB::table('skills')->insert([
            [
                'user_id' => $userId,
                'skill_name' => 'Laravel Framework',
                'proficiency_level' => 'Advanced',
                'category' => 'Backend',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'user_id' => $userId,
                'skill_name' => 'Tailwind CSS',
                'proficiency_level' => 'Intermediate',
                'category' => 'Frontend',
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'user_id' => $userId,
                'skill_name' => 'MySQL Database',
                'proficiency_level' => 'Advanced',
                'category' => 'Database',
                'created_at' => now(), 'updated_at' => now()
            ]
        ]);

        // 5. OTOMATIS ISI DATA MENU EXPERIENCES
        DB::table('experiences')->insert([
            'user_id' => $userId,
            'position_title' => 'Fullstack Web Developer Intern',
            'organization_name' => 'PT Tech Studio Indonesia',
            'start_date' => '2025-01-10',
            'end_date' => null,
            'is_current' => true,
            'description' => 'Mengembangkan dan memelihara aplikasi internal perusahaan berbasis Laravel, Tailwind, dan Filament panel.',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 6. OTOMATIS ISI DATA MENU CONTACTS
        DB::table('contacts')->insert([
            [
                'user_id' => $userId,
                'contact_type' => 'WhatsApp',
                'contact_value' => '081234567890',
                'is_public' => true,
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'user_id' => $userId,
                'contact_type' => 'GitHub',
                'contact_value' => 'github.com/daffa',
                'is_public' => true,
                'created_at' => now(), 'updated_at' => now()
            ]
        ]);

        // 7. OTOMATIS ISI DATA MENU PROJECTS
        DB::table('projects')->insert([
            'user_id' => $userId,
            'project_title' => 'Web Portfolio System v2',
            'project_type' => 'Web Application',
            'role' => 'Lead Developer',
            'client_name' => 'Personal Project',
            'start_date' => '2026-05-01',
            'end_date' => '2026-06-08',
            'is_ongoing' => false,
            'description' => 'Sistem informasi portofolio dinamis menggunakan arsitektur Laravel terbaru & manajemen Filament admin panel.',
            'technologies' => 'Laravel, Filament, TailwindCSS, MySQL',
            'project_url' => 'http://127.0.0.1:8000',
            'github_url' => 'https://github.com/daffa/portfolio',
            'thumbnail' => 'default-project.png',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}