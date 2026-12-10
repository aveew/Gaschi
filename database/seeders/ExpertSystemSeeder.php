<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Interest;
use App\Models\Recommendation;
use App\Models\Rule;
use Illuminate\Database\Seeder;

class ExpertSystemSeeder extends Seeder
{
    /**
     * Seed the Informatics Engineering concentration expert system data.
     */
    public function run(): void
    {
        $aiCourse = Course::updateOrCreate(
            ['code' => 'IF101'],
            ['name' => 'Kecerdasan Buatan']
        );

        $rplCourse = Course::updateOrCreate(
            ['code' => 'IF102'],
            ['name' => 'Rekayasa Perangkat Lunak']
        );

        $netCourse = Course::updateOrCreate(
            ['code' => 'IF103'],
            ['name' => 'Jaringan Komputer']
        );

        $algoCourse = Course::updateOrCreate(
            ['code' => 'IF104'],
            ['name' => 'Struktur Data & Algoritma']
        );

        $dsInterest = Interest::updateOrCreate(
            ['name' => 'Data Science'],
            ['description' => 'Minat pada analisis data, machine learning, penalaran cerdas, dan pemodelan prediktif.']
        );

        $webInterest = Interest::updateOrCreate(
            ['name' => 'Web Development'],
            ['description' => 'Minat pada perancangan arsitektur aplikasi web, backend/frontend, dan rekayasa perangkat lunak modern.']
        );

        $secInterest = Interest::updateOrCreate(
            ['name' => 'Cyber Security'],
            ['description' => 'Minat pada keamanan jaringan, pengujian penetrasi, kriptografi, dan infrastruktur server.']
        );

        $aiRec = Recommendation::updateOrCreate(
            ['title' => 'Konsentrasi AI'],
            [
                'thesis_examples' => [
                    'Sistem Pakar Diagnosis Dini Penyakit Tanaman Padi Menggunakan Forward Chaining dan Certainty Factor',
                    'Analisis Sentimen Ulasan Layanan Kampus Berbasis IndoBERT dan Deep Learning',
                ],
                'description' => 'Fokus pada pengembangan sistem cerdas, machine learning, pengolahan bahasa alami, dan computer vision.',
            ]
        );

        $seRec = Recommendation::updateOrCreate(
            ['title' => 'Konsentrasi Software Engineering'],
            [
                'thesis_examples' => [
                    'Pengembangan Platform Manajemen Tugas Akhir Berbasis Arsitektur Microservices dengan Laravel',
                    'Implementasi Automated Testing dan CI/CD Pipeline pada Sistem Informasi Akademik',
                ],
                'description' => 'Fokus pada rekayasa perangkat lunak skala besar, arsitektur aplikasi web/mobile, clean code, dan DevOps.',
            ]
        );

        $netRec = Recommendation::updateOrCreate(
            ['title' => 'Konsentrasi Jaringan'],
            [
                'thesis_examples' => [
                    'Deteksi Dini Serangan DDoS pada Jaringan Kampus Menggunakan Snort IDS dan Machine Learning',
                    'Perancangan Zero Trust Network Architecture untuk Infrastruktur Layanan Akademik Terdistribusi',
                ],
                'description' => 'Fokus pada infrastruktur jaringan komputer, keamanan siber, cloud networking, dan administrasi sistem.',
            ]
        );

        Rule::updateOrCreate(
            ['recommendation_id' => $aiRec->id],
            [
                'conditions' => [
                    'required_courses' => [
                        ['course_id' => $aiCourse->id, 'min_grade' => 'B'],
                        ['course_id' => $algoCourse->id, 'min_grade' => 'B'],
                    ],
                    'required_interests' => [$dsInterest->id],
                ],
                'cf_weight' => 0.90,
                'description' => 'Aturan R1: Nilai Kecerdasan Buatan >= B, Struktur Data & Algoritma >= B, serta minat Data Science mengarah ke Konsentrasi AI.',
            ]
        );

        Rule::updateOrCreate(
            ['recommendation_id' => $seRec->id],
            [
                'conditions' => [
                    'required_courses' => [
                        ['course_id' => $rplCourse->id, 'min_grade' => 'B'],
                        ['course_id' => $algoCourse->id, 'min_grade' => 'C'],
                    ],
                    'required_interests' => [$webInterest->id],
                ],
                'cf_weight' => 0.85,
                'description' => 'Aturan R2: Nilai Rekayasa Perangkat Lunak >= B, Struktur Data & Algoritma >= C, serta minat Web Development mengarah ke Konsentrasi Software Engineering.',
            ]
        );

        Rule::updateOrCreate(
            ['recommendation_id' => $netRec->id],
            [
                'conditions' => [
                    'required_courses' => [
                        ['course_id' => $netCourse->id, 'min_grade' => 'B'],
                    ],
                    'required_interests' => [$secInterest->id],
                ],
                'cf_weight' => 0.88,
                'description' => 'Aturan R3: Nilai Jaringan Komputer >= B serta minat Cyber Security mengarah ke Konsentrasi Jaringan.',
            ]
        );
    }
}
