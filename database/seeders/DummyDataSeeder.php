<?php

namespace Database\Seeders;

use App\Models\Attendee;
use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\EventSpeaker;
use App\Models\EventSyllabus;
use App\Models\Speaker;
use App\Models\TicketBenefit;
use App\Models\TicketTier;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DummyDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // ---------------------------------------------------------------------
        // 1. DATA DUMMY SPEAKERS (PEMBICARA)
        // ---------------------------------------------------------------------
        $speakersData = [
            [
                'name'        => 'Dr. Sandhika Galih, S.T., M.T.',
                'email'       => 'sandhika@webunpas.ac.id',
                'expertise'   => 'Web Development & Modern JavaScript',
                'institution' => 'Web Programming UNPAS',
                'bio'         => 'Dosen dan praktisi web development dengan pengalaman lebih dari 10 tahun.',
            ],
            [
                'name'        => 'Ir. Budi Raharjo, M.Sc., Ph.D.',
                'email'       => 'budi@securitylab.id',
                'expertise'   => 'Cyber Security & Network Defense',
                'institution' => 'Institut Teknologi Bandung',
                'bio'         => 'Pakar keamanan siber nasional, akademisi, dan pendiri berbagai startup teknologi.',
            ],
            [
                'name'        => 'Putri Handayani, B.Eng., MBA',
                'email'       => 'putri.handayani@unicorn.co.id',
                'expertise'   => 'Product Management & Growth Hacking',
                'institution' => 'Tech Unicorn Indonesia',
                'bio'         => 'Head of Product dengan pengalaman memimpin tim produk berskala jutaan pengguna.',
            ],
            [
                'name'        => 'Ahmad Fauzi, S.Kom.',
                'email'       => 'ahmad.fauzi@cloudarchitect.id',
                'expertise'   => 'Cloud Infrastructure & DevOps',
                'institution' => 'AWS Community Hero',
                'bio'         => 'Cloud architect bersertifikasi AWS & GCP spesialis arsitektur sistem terdistribusi.',
            ],
            [
                'name'        => 'Maya Safitri, S.E., M.M.',
                'email'       => 'maya.safitri@alphaventures.vc',
                'expertise'   => 'Venture Capital & Financial Planning',
                'institution' => 'Alpha Ventures Capital',
                'bio'         => 'Managing Partner di venture capital tahap awal yang mendanai lebih dari 30 startup.',
            ],
        ];

        $speakers = [];
        foreach ($speakersData as $data) {
            $speakers[] = Speaker::updateOrCreate(['email' => $data['email']], $data);
        }

        // ---------------------------------------------------------------------
        // 2. DATA DUMMY ATTENDEES (PESERTA)
        // ---------------------------------------------------------------------
        $attendeesData = [
            [
                'full_name'   => 'Daffa Aliefiandy Yudhistira',
                'email'       => 'daffa.alief@student.telkomuniversity.ac.id',
                'phone'       => '081234567890',
                'institution' => 'Telkom University',
            ],
            [
                'full_name'   => 'Siti Nurhaliza',
                'email'       => 'siti.nurhaliza@ui.ac.id',
                'phone'       => '082198765432',
                'institution' => 'Universitas Indonesia',
            ],
            [
                'full_name'   => 'Rizky Pratama',
                'email'       => 'rizky.pratama@itb.ac.id',
                'phone'       => '085712349876',
                'institution' => 'Institut Teknologi Bandung',
            ],
            [
                'full_name'   => 'Anisa Rahmawati',
                'email'       => 'anisa.rahma@ugm.ac.id',
                'phone'       => '087811223344',
                'institution' => 'Universitas Gadjah Mada',
            ],
            [
                'full_name'   => 'Fajar Ramadhan',
                'email'       => 'fajar.ramadhan@digitech.id',
                'phone'       => '089988776655',
                'institution' => 'PT Digital Teknologi Nusantara',
            ],
            [
                'full_name'   => 'Bella Devina',
                'email'       => 'bella.devina@fintech.co.id',
                'phone'       => '081399887711',
                'institution' => 'Fintech Solution Asia',
            ],
        ];

        $attendees = [];
        foreach ($attendeesData as $data) {
            $attendees[] = Attendee::updateOrCreate(['email' => $data['email']], $data);
        }

        // ---------------------------------------------------------------------
        // 3. DATA DUMMY EVENTS (ACARA)
        //    'owner' adalah email akun dari UserSeeder. Staff hanya melihat event
        //    miliknya, Admin melihat semuanya.
        // ---------------------------------------------------------------------
        $eventsData = [
            [
                'owner'            => 'admin@gmail.com',
                'event_code'       => 'EVT-AI-CLOUD-2026',
                'title'            => 'TechFest 2026: Generative AI & Cloud Architecture Summit',
                'category'         => 'Teknologi',
                'description'      => 'Konferensi teknologi terbesar yang membahas tren revolusi Artificial Intelligence, Cloud Native, dan DevOps modern untuk membangun aplikasi enterprise tangguh.',
                'session_duration' => 120,
                'total_sessions'   => 4,
                'status'           => 'Published',
                'syllabuses'       => [
                    [
                        'module_number' => 1,
                        'title'         => 'Keynote: Masa Depan AI Agent & Large Language Models di Industri',
                        'duration'      => 90,
                        'description'   => 'Evolusi AI dari generative dasar menuju multi-agent autonomous framework.',
                    ],
                    [
                        'module_number' => 2,
                        'title'         => 'Arsitektur Cloud Skala Besar & Serverless Computing',
                        'duration'      => 120,
                        'description'   => 'Teknik deploy mikroservis dengan ketahanan tinggi dan biaya efisien.',
                    ],
                    [
                        'module_number' => 3,
                        'title'         => 'Hands-on: Integrasi AI API ke dalam Backend Laravel & Node.js',
                        'duration'      => 120,
                        'description'   => 'Praktik implementasi function calling dan vector embeddings.',
                    ],
                ],
                'tiers'            => [
                    [
                        'tier_name'       => 'Early Bird',
                        'price'           => 150000,
                        'quota'           => 100,
                        'available_seats' => 75,
                        'benefits'        => ['Akses Sesi Utama', 'E-Certificate', 'Modul Digital'],
                    ],
                    [
                        'tier_name'       => 'Regular',
                        'price'           => 250000,
                        'quota'           => 200,
                        'available_seats' => 180,
                        'benefits'        => ['Akses Sesi Utama', 'E-Certificate', 'Modul Digital', 'Lunch & Coffee Break'],
                    ],
                    [
                        'tier_name'       => 'VIP Pass',
                        'price'           => 600000,
                        'quota'           => 50,
                        'available_seats' => 35,
                        'benefits'        => ['Kursi Baris Depan VIP', 'Networking Dinner Bersama Pembicara', 'Merchandise Eksklusif', 'Akses Rekaman Video Seumur Hidup'],
                    ],
                ],
            ],
            [
                'owner'            => 'staff@gmail.com',
                'event_code'       => 'EVT-LARAVEL-2026',
                'title'            => 'Mastering Modern Fullstack: Laravel 10 API & Frontend Integration',
                'category'         => 'Teknologi',
                'description'      => 'Workshop praktis intensif pembuatan RESTful API kelas industri menggunakan Laravel, JWT/Sanctum Authentication, dan integrasi frontend.',
                'session_duration' => 90,
                'total_sessions'   => 3,
                'status'           => 'Published',
                'syllabuses'       => [
                    [
                        'module_number' => 1,
                        'title'         => 'Best Practices Desain Endpoint REST API & API Resource',
                        'duration'      => 90,
                        'description'   => 'Standardisasi response JSON, handling exception, dan routing terstruktur.',
                    ],
                    [
                        'module_number' => 2,
                        'title'         => 'Validasi Request, Database Eloquent Relation, dan Keamanan API',
                        'duration'      => 90,
                        'description'   => 'Mencegah SQL injection, validasi payload rumit, dan otorisasi role user.',
                    ],
                    [
                        'module_number' => 3,
                        'title'         => 'Testing API Menggunakan Postman & Automated Test Suite',
                        'duration'      => 90,
                        'description'   => 'Membuat collection Postman, assertion test, dan dokumentasi otomatis.',
                    ],
                ],
                'tiers'            => [
                    [
                        'tier_name'       => 'Tiket Mahasiswa',
                        'price'           => 50000,
                        'quota'           => 80,
                        'available_seats' => 60,
                        'benefits'        => ['Akses Live Workshop', 'Source Code Repository', 'E-Sertifikat'],
                    ],
                    [
                        'tier_name'       => 'Tiket Profesional',
                        'price'           => 175000,
                        'quota'           => 120,
                        'available_seats' => 95,
                        'benefits'        => ['Akses Live Workshop', 'Source Code Repository', 'E-Sertifikat', 'Sesi Konsultasi 1-on-1'],
                    ],
                ],
            ],
            [
                'owner'            => 'admin@gmail.com',
                'event_code'       => 'EVT-BIZ-GROWTH-2026',
                'title'            => 'Startup Growth Summit: From 0 to $1M ARR Strategy',
                'category'         => 'Bisnis',
                'description'      => 'Panduan strategis bagi para founder, product lead, dan marketer untuk mengakselerasi pertumbuhan bisnis dari fase validasi produk menuju profitabilitas.',
                'session_duration' => 90,
                'total_sessions'   => 3,
                'status'           => 'Published',
                'syllabuses'       => [
                    [
                        'module_number' => 1,
                        'title'         => 'Product-Market Fit & Validasi Value Proposition',
                        'duration'      => 90,
                        'description'   => 'Metodologi lean startup untuk memvalidasi kebutuhan pasar sebelum scaling.',
                    ],
                    [
                        'module_number' => 2,
                        'title'         => 'Fundraising Blueprint & Negosiasi Term Sheet VC',
                        'duration'      => 90,
                        'description'   => 'Langkah meyakinkan investor venture capital dan menyusun financial model.',
                    ],
                ],
                'tiers'            => [
                    [
                        'tier_name'       => 'Founder Pass',
                        'price'           => 350000,
                        'quota'           => 60,
                        'available_seats' => 40,
                        'benefits'        => ['Akses Sesi Seminar', 'Template Pitch Deck VC', 'Networking Session'],
                    ],
                    [
                        'tier_name'       => 'Executive VIP',
                        'price'           => 850000,
                        'quota'           => 25,
                        'available_seats' => 15,
                        'benefits'        => ['Akses Seluruh Sesi', 'Private Pitching ke Investor Partner', 'Eksklusif Business Lounge'],
                    ],
                ],
            ],
            [
                'owner'            => 'staff@gmail.com',
                'event_code'       => 'EVT-CYBER-SEC-2026',
                'title'            => 'National Cybersecurity Conference: Threat Defense & Incident Response',
                'category'         => 'Teknologi',
                'description'      => 'Simulasi pertahanan siber mendalam untuk menghadapi serangan ransomware, zero-day vulnerabilities, dan pelanggaran data privasi.',
                'session_duration' => 180,
                'total_sessions'   => 5,
                'status'           => 'Draft',
                'syllabuses'       => [
                    [
                        'module_number' => 1,
                        'title'         => 'Lanskap Ancaman Siber Global & Regulasi UU PDP',
                        'duration'      => 120,
                        'description'   => 'Kepatuhan perlindungan data pribadi dan standar keamanan ISO 27001.',
                    ],
                ],
                'tiers'            => [
                    [
                        'tier_name'       => 'General Admission',
                        'price'           => 200000,
                        'quota'           => 150,
                        'available_seats' => 150,
                        'benefits'        => ['Akses Konferensi', 'Sertifikat Kehadiran'],
                    ],
                ],
            ],
            [
                'owner'            => 'staff@gmail.com',
                'event_code'       => 'EVT-UMKM-2026',
                'title'            => 'Digital Marketing untuk UMKM: Dari Konten ke Penjualan',
                'category'         => 'Bisnis',
                'description'      => 'Kelas praktis bagi pelaku UMKM untuk menyusun konten, mengelola marketplace, dan mengukur hasil promosi digital.',
                'session_duration' => 60,
                'total_sessions'   => 2,
                'status'           => 'Published',
                'syllabuses'       => [
                    [
                        'module_number' => 1,
                        'title'         => 'Menyusun Konten Promosi yang Relevan',
                        'duration'      => 60,
                        'description'   => 'Menentukan target pembeli, jadwal konten, dan format yang sesuai.',
                    ],
                    [
                        'module_number' => 2,
                        'title'         => 'Mengukur Hasil Iklan dan Penjualan',
                        'duration'      => 60,
                        'description'   => 'Membaca metrik dasar iklan dan menghitung biaya per pembelian.',
                    ],
                ],
                'tiers'            => [
                    [
                        'tier_name'       => 'Tiket Umum',
                        'price'           => 75000,
                        'quota'           => 100,
                        'available_seats' => 88,
                        'benefits'        => ['Akses Kelas', 'Template Kalender Konten', 'E-Sertifikat'],
                    ],
                ],
            ],
            [
                'owner'            => 'admin@gmail.com',
                'event_code'       => 'EVT-DATA-2025',
                'title'            => 'Data Analytics Bootcamp 2025',
                'category'         => 'Teknologi',
                'description'      => 'Bootcamp dasar analisis data menggunakan SQL dan visualisasi dashboard. Event ini sudah selesai dan diarsipkan.',
                'session_duration' => 120,
                'total_sessions'   => 2,
                'status'           => 'Archived',
                'syllabuses'       => [
                    [
                        'module_number' => 1,
                        'title'         => 'Dasar SQL untuk Analisis Data',
                        'duration'      => 120,
                        'description'   => 'Query agregasi, join antar tabel, dan pembersihan data.',
                    ],
                    [
                        'module_number' => 2,
                        'title'         => 'Membangun Dashboard yang Mudah Dibaca',
                        'duration'      => 120,
                        'description'   => 'Memilih grafik yang tepat dan menyusun laporan ringkas.',
                    ],
                ],
                'tiers'            => [
                    [
                        'tier_name'       => 'Regular',
                        'price'           => 300000,
                        'quota'           => 40,
                        'available_seats' => 0,
                        'benefits'        => ['Akses Seluruh Sesi', 'Dataset Latihan', 'E-Sertifikat'],
                    ],
                ],
            ],
        ];

        // ---------------------------------------------------------------------
        // PROSES INSERT EVENT, SYLLABUS, TICKET TIER, BENEFIT, REGISTRATION
        // ---------------------------------------------------------------------
        $ownerIds = User::whereIn('email', array_column($eventsData, 'owner'))->pluck('id', 'email');

        // Variasi status supaya filter pembayaran dan kehadiran ada isinya
        $registrationStatuses = [
            ['Paid', 'Hadir'],
            ['Pending', 'Belum Hadir'],
            ['Paid', 'Belum Hadir'],
            ['Cancelled', 'Belum Hadir'],
        ];
        $registrationNumber = 0;

        foreach ($eventsData as $index => $eData) {
            $syllabuses = $eData['syllabuses'];
            $tiers = $eData['tiers'];
            $ownerEmail = $eData['owner'];
            unset($eData['syllabuses'], $eData['tiers'], $eData['owner']);

            $event = Event::updateOrCreate(
                ['event_code' => $eData['event_code']],
                $eData
            );

            // Pemilik hanya diisi jika masih kosong, supaya pilihan Admin
            // lewat form Edit Event tidak tertimpa saat seeder dijalankan ulang.
            if ($event->user_id === null) {
                if (isset($ownerIds[$ownerEmail])) {
                    $event->update(['user_id' => $ownerIds[$ownerEmail]]);
                } else {
                    $this->command?->warn("Akun {$ownerEmail} belum ada, {$event->event_code} dibuat tanpa pemilik. Jalankan UserSeeder dulu.");
                }
            }

            // Insert Syllabuses
            $createdSyllabuses = [];
            foreach ($syllabuses as $syl) {
                $createdSyllabuses[] = EventSyllabus::updateOrCreate(
                    [
                        'event_id'      => $event->id,
                        'module_number' => $syl['module_number'],
                    ],
                    [
                        'title'       => $syl['title'],
                        'duration'    => $syl['duration'],
                        'description' => $syl['description'],
                    ]
                );
            }

            // Hubungkan Speaker ke Event (EventSpeaker)
            $speakerForEvent = $speakers[$index % count($speakers)];
            $syllabusId = !empty($createdSyllabuses) ? $createdSyllabuses[0]->id : null;

            EventSpeaker::firstOrCreate(
                [
                    'event_id'   => $event->id,
                    'speaker_id' => $speakerForEvent->id,
                ],
                [
                    'syllabus_id' => $syllabusId,
                    'role_topic'  => 'Keynote Speaker & Instruktur',
                ]
            );

            // Insert Ticket Tiers & Benefits
            foreach ($tiers as $tData) {
                $benefits = $tData['benefits'];

                $ticketTier = TicketTier::updateOrCreate(
                    [
                        'event_id'  => $event->id,
                        'tier_name' => $tData['tier_name'],
                    ],
                    [
                        'price'           => $tData['price'],
                        'quota'           => $tData['quota'],
                        'available_seats' => $tData['available_seats'],
                        'benefits'        => $benefits,
                    ]
                );

                // Insert ke relasi ticket_benefits tabel jika belum ada
                foreach ($benefits as $benefitText) {
                    TicketBenefit::firstOrCreate([
                        'ticket_tier_id' => $ticketTier->id,
                        'benefit'        => $benefitText,
                    ]);
                }

                // Dua registrasi dummy per kategori tiket, pesertanya bergiliran
                for ($i = 0; $i < 2; $i++) {
                    $attendee = $attendees[$registrationNumber % count($attendees)];
                    [$paymentStatus, $attendanceStatus] = $registrationStatuses[$registrationNumber % count($registrationStatuses)];
                    $registrationNumber++;
                    $regCode = 'REG-' . strtoupper(Str::random(8));

                    EventRegistration::firstOrCreate(
                        [
                            'event_id'       => $event->id,
                            'ticket_tier_id' => $ticketTier->id,
                            'attendee_id'    => $attendee->id,
                        ],
                        [
                            'registration_code' => $regCode,
                            'qr_code_hash'      => hash('sha256', $regCode . $event->id),
                            'payment_status'    => $paymentStatus,
                            'attendance_status' => $attendanceStatus,
                        ]
                    );
                }
            }
        }
    }
}
