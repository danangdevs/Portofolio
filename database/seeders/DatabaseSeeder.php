<?php

namespace Database\Seeders;

use App\Models\Profile;
use App\Models\Skill;
use App\Models\Project;
use App\Models\Contact;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Profile
        Profile::create([
            'name' => 'John Doe',
            'title' => 'Full Stack Web Developer',
            'bio' => 'Saya adalah seorang web developer yang passionate dalam membangun aplikasi web modern dan responsif. Dengan pengalaman lebih dari 3 tahun di bidang pengembangan web, saya menguasai berbagai teknologi frontend dan backend. Saya selalu bersemangat untuk belajar teknologi baru dan menerapkannya dalam proyek-proyek yang saya kerjakan.',
            'email' => 'johndoe@example.com',
            'phone' => '+62 812 3456 7890',
            'address' => 'Jakarta, Indonesia',
            'photo' => null,
            'github' => 'https://github.com/johndoe',
            'linkedin' => 'https://linkedin.com/in/johndoe',
            'instagram' => 'https://instagram.com/johndoe',
            'twitter' => 'https://twitter.com/johndoe',
        ]);

        // Create Skills
        $skills = [
            ['name' => 'HTML & CSS', 'percentage' => 95, 'icon' => 'fab fa-html5', 'category' => 'Frontend', 'sort_order' => 1],
            ['name' => 'JavaScript', 'percentage' => 90, 'icon' => 'fab fa-js', 'category' => 'Frontend', 'sort_order' => 2],
            ['name' => 'PHP', 'percentage' => 88, 'icon' => 'fab fa-php', 'category' => 'Backend', 'sort_order' => 3],
            ['name' => 'Laravel', 'percentage' => 85, 'icon' => 'fab fa-laravel', 'category' => 'Backend', 'sort_order' => 4],
            ['name' => 'MySQL', 'percentage' => 82, 'icon' => 'fas fa-database', 'category' => 'Database', 'sort_order' => 5],
            ['name' => 'TailwindCSS', 'percentage' => 90, 'icon' => 'fab fa-css3', 'category' => 'Frontend', 'sort_order' => 6],
            ['name' => 'Git & GitHub', 'percentage' => 85, 'icon' => 'fab fa-git-alt', 'category' => 'Tools', 'sort_order' => 7],
            ['name' => 'React.js', 'percentage' => 75, 'icon' => 'fab fa-react', 'category' => 'Frontend', 'sort_order' => 8],
        ];

        foreach ($skills as $skill) {
            Skill::create($skill);
        }

        // Create Projects
        $projects = [
            [
                'title' => 'E-Commerce Platform',
                'description' => 'Sebuah platform e-commerce lengkap dengan fitur keranjang belanja, pembayaran, dan manajemen produk. Dibangun dengan Laravel dan TailwindCSS.',
                'image' => null,
                'demo_url' => 'https://demo.example.com/ecommerce',
                'github_url' => 'https://github.com/johndoe/ecommerce',
                'technologies' => 'Laravel,MySQL,TailwindCSS,Alpine.js',
                'is_featured' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'Task Management App',
                'description' => 'Aplikasi manajemen tugas dengan fitur drag-and-drop, reminder, dan kolaborasi tim. Menggunakan React untuk frontend yang interaktif.',
                'image' => null,
                'demo_url' => 'https://demo.example.com/taskapp',
                'github_url' => 'https://github.com/johndoe/taskapp',
                'technologies' => 'React,Node.js,MongoDB,TailwindCSS',
                'is_featured' => true,
                'sort_order' => 2,
            ],
            [
                'title' => 'Blog CMS',
                'description' => 'Content Management System untuk blog dengan editor WYSIWYG, kategori, tag, dan optimasi SEO.',
                'image' => null,
                'demo_url' => 'https://demo.example.com/blog',
                'github_url' => 'https://github.com/johndoe/blog-cms',
                'technologies' => 'Laravel,Vue.js,MySQL,TailwindCSS',
                'is_featured' => true,
                'sort_order' => 3,
            ],
            [
                'title' => 'Weather Dashboard',
                'description' => 'Dashboard cuaca real-time dengan visualisasi data dan prediksi 7 hari ke depan menggunakan API OpenWeatherMap.',
                'image' => null,
                'demo_url' => 'https://demo.example.com/weather',
                'github_url' => 'https://github.com/johndoe/weather',
                'technologies' => 'JavaScript,Chart.js,API,CSS3',
                'is_featured' => false,
                'sort_order' => 4,
            ],
        ];

        foreach ($projects as $project) {
            Project::create($project);
        }

        // Create sample Contact messages
        $contacts = [
            [
                'name' => 'Budi Santoso',
                'email' => 'budi@example.com',
                'subject' => 'Pertanyaan tentang Project',
                'message' => 'Halo, saya tertarik dengan project e-commerce yang Anda buat. Apakah bisa dimodifikasi untuk toko online fashion?',
                'is_read' => false,
            ],
            [
                'name' => 'Siti Rahayu',
                'email' => 'siti@example.com',
                'subject' => 'Kerja Sama',
                'message' => 'Saya ingin mengajak kerja sama untuk mengembangkan aplikasi mobile. Mohon hubungi saya untuk diskusi lebih lanjut.',
                'is_read' => true,
            ],
        ];

        foreach ($contacts as $contact) {
            Contact::create($contact);
        }
    }
}
