<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Event;

class EventSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $events = [
            [
                'title' => 'Workshop Laravel untuk Pemula',
                'description' => 'Workshop intensif 1 hari tentang framework Laravel. Peserta akan belajar membuat aplikasi web dari nol, memahami konsep MVC, routing, Blade templating, dan Eloquent ORM. Cocok untuk developer yang ingin meningkatkan skill web development.',
                'event_date' => now()->addDays(7)->setTime(9, 0),
            ],
            [
                'title' => 'Seminar Teknologi AI & Machine Learning',
                'description' => 'Seminar nasional membahas tren terbaru dalam dunia Artificial Intelligence dan Machine Learning. Menghadirkan pembicara dari industri dan akademisi terkemuka. Topik meliputi Large Language Models, Computer Vision, dan implementasi AI di berbagai sektor.',
                'event_date' => now()->addDays(14)->setTime(13, 0),
            ],
            [
                'title' => 'Hackathon Web Development 2026',
                'description' => 'Kompetisi hackathon 48 jam untuk membangun solusi web inovatif. Tim terdiri dari 3-5 orang. Hadiah total Rp 50 juta untuk 3 pemenang. Disediakan mentor, makanan, dan tempat istirahat selama acara berlangsung.',
                'event_date' => now()->addDays(21)->setTime(8, 0),
            ],
            [
                'title' => 'Meetup React Native Developer Indonesia',
                'description' => 'Meetup bulanan untuk developer React Native di Indonesia. Sharing session tentang best practices, tips & tricks, dan pengalaman membangun aplikasi mobile cross-platform. Networking session dan doorprize menarik untuk peserta.',
                'event_date' => now()->addDays(10)->setTime(18, 30),
            ],
            [
                'title' => 'Conference DevOps & Cloud Computing',
                'description' => 'Konferensi 2 hari membahas praktik DevOps modern dan cloud computing. Materi meliputi CI/CD, containerization dengan Docker & Kubernetes, infrastructure as code, dan monitoring. Hands-on lab session tersedia.',
                'event_date' => now()->addDays(30)->setTime(8, 30),
            ],
        ];

        foreach ($events as $event) {
            Event::create($event);
        }
    }
}
