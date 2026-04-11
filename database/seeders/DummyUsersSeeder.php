<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DummyUsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. User Kosong - Resets to pure empty state
        $user1 = \App\Models\User::updateOrCreate(
            ['email' => 'user.kosong@hdii.com'],
            [
                'name' => 'User Kosong',
                'password' => bcrypt('password123'),
                'is_paid' => true,
                'is_default_password' => false,
                'email_verified_at' => now(),
                'institution' => 'Universitas Indonesia',
                'phone' => '081234567890',
                'city' => 'Jakarta',
                'membership_type' => 'Anggota Biasa',
                'education' => 'S1 Desain Interior',
                'experience' => 'Junior Designer at Arkamaya',
                'portfolio_link' => 'https://behance.net/userkosong',
                'doc_link' => 'https://google.com/drive/docs',
                'ska_status' => 'not_eligible',
                'ska_application_date' => null,
            ]
        );
        $user1->events()->detach();

        // 2. User SKA - Resets to exactly 5 participations
        $user2 = \App\Models\User::updateOrCreate(
            ['email' => 'user.ska@hdii.com'],
            [
                'name' => 'Muhammad Ariq Zaidan',
                'password' => bcrypt('password123'),
                'is_paid' => true,
                'is_default_password' => false,
                'email_verified_at' => now(),
                'institution' => 'IDN Solo',
                'phone' => '089696685388',
                'city' => 'MALANG',
                'membership_type' => 'Kehormatan',
                'education' => 'S1 Teknik Informatika',
                'experience' => 'Lorem Ipsum dolor sit amet, consectetur adipiscing elit.',
                'portfolio_link' => 'https://portfolio.ariq.com',
                'doc_link' => 'https://drive.google.com/file/d/12345',
                'ska_status' => 'not_eligible',
            ]
        );
        $user2->events()->detach();

        // 3. Dummy Sponsors
        \App\Models\User::updateOrCreate(
            ['email' => 'sponsor.arkamaya@hdii.com'],
            [
                'name' => 'Arkamaya Group',
                'password' => bcrypt('password123'),
                'is_paid' => true,
                'is_default_password' => false,
                'email_verified_at' => now(),
                'is_sponsor' => true,
                'company_name' => 'Arkamaya Group',
                'phone' => '021-555666',
                'city' => 'Surabaya',
                'institution' => 'Arkamaya Holding',
            ]
        );

        \App\Models\User::updateOrCreate(
            ['email' => 'sponsor.duma@hdii.com'],
            [
                'name' => 'Duma Indonesia',
                'password' => bcrypt('password123'),
                'is_paid' => true,
                'is_default_password' => false,
                'email_verified_at' => now(),
                'is_sponsor' => true,
                'company_name' => 'Duma Pintu',
                'phone' => '031-777888',
                'city' => 'Sidoarjo',
                'institution' => 'PT Duma Indonesia',
            ]
        );

        // 4. Dummy Admin
        \App\Models\User::updateOrCreate(
            ['email' => 'admin@hdii.com'],
            [
                'name' => 'Administrator HDII',
                'password' => bcrypt('password123'),
                'is_paid' => true,
                'is_default_password' => false,
                'email_verified_at' => now(),
                'is_admin' => true,
                'member_number' => '001/JATIM/SBY/ADM',
                'phone' => '081122334455',
                'city' => 'Surabaya',
                'membership_type' => 'Anggota Profesional',
                'institution' => 'HDII Jawa Timur',
                'education' => 'S2 Manajemen Desain',
                'experience' => '15 years of experience in interior design management.',
            ]
        );

        // 5. Official Member (Verified)
        \App\Models\User::updateOrCreate(
            ['email' => 'member.yaya@hdii.com'],
            [
                'name' => 'Yaya',
                'password' => bcrypt('password123'),
                'is_paid' => true,
                'member_number' => '098/JATIM/SBY/AP',
                'is_default_password' => false,
                'email_verified_at' => now(),
                'phone' => '08980799789',
                'city' => 'SBY',
                'membership_type' => 'Anggota Profesional',
                'institution' => 'Universitas Surabaya',
            ]
        );

        // 6. New Unpaid Registrant
        \App\Models\User::updateOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => bcrypt('password123'),
                'is_paid' => false,
                'is_default_password' => true,
                'email_verified_at' => now(),
                'membership_type' => 'Belum dipilih',
            ]
        );

        $events = \App\Models\Event::take(5)->get();
        foreach ($events as $event) {
            $user2->events()->attach($event->id, [
                'status' => 'hadir',
                'participated_at' => now()->subDays(rand(1, 30)),
            ]);
        }
    }
}
