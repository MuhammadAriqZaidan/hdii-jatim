<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $events = [
            // Kegiatan (Activities)
            [
                'title' => 'Seminar Desain Interior 2026',
                'slug' => 'seminar-desain-interior-2026',
                'type' => 'activity',
                'date' => '2026-03-15',
                'location' => 'Surabaya',
                'description' => 'Seminar membahas tren desain interior terbaru pasca era modern.',
                'image' => '/images/kegiatan/seminar.jpg',
                'price' => 150000,
            ],
            [
                'title' => 'Workshop Digital Rendering',
                'slug' => 'workshop-digital-rendering',
                'type' => 'activity',
                'date' => '2026-04-10',
                'location' => 'Online',
                'description' => 'Workshop teknis menggunakan software rendering populer di industri.',
                'image' => '/images/kegiatan/workshop.jpg',
                'price' => 200000,
            ],
            [
                'title' => 'Diskusi Profesi: Etika Desainer',
                'slug' => 'diskusi-profesi-etika-desainer',
                'type' => 'activity',
                'date' => '2026-05-05',
                'location' => 'Malang',
                'description' => 'Diskusi santai namun mendalam mengenai etika profesi desain interior.',
                'image' => '/images/kegiatan/diskusi.jpg',
                'price' => 0,
            ],
            
            // Kompetisi (Competitions)
            [
                'title' => 'HDII Design Award 2026',
                'slug' => 'hdii-design-award-2026',
                'type' => 'competition',
                'date' => '2026-06-01',
                'location' => 'Online',
                'description' => 'Ajang penghargaan bergengsi bagi desainer interior se-Jawa Timur.',
                'image' => '/images/kompetisi/hdii_award.jpg',
                'price' => 250000,
            ],
            [
                'title' => 'Lomba Desain Interior Muda',
                'slug' => 'lomba-desain-interior-muda',
                'type' => 'competition',
                'date' => '2026-07-15',
                'location' => 'Surabaya',
                'description' => 'Kompetisi yang dikhususkan bagi mahasiswa dan desainer baru.',
                'image' => '/images/kompetisi/lomba_muda.jpg',
                'price' => 100000,
            ],
            [
                'title' => 'Inovasi Desain Ramah Lingkungan',
                'slug' => 'inovasi-desain-ramah-lingkungan',
                'type' => 'competition',
                'date' => '2026-08-20',
                'location' => 'Virtual',
                'description' => 'Lomba merancang ruang berkonsep green-design tanpa mengurangi estetika.',
                'image' => '/images/kompetisi/inovasi_lingkungan.jpg',
                'price' => 75000,
            ]
        ];

        foreach ($events as $event) {
            \App\Models\Event::updateOrCreate(['slug' => $event['slug']], $event);
        }
    }
}
