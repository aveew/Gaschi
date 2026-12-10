<?php

namespace App\Console\Commands;

use App\Models\ConsultationHistory;
use App\Models\Course;
use App\Models\Interest;
use App\Services\InferenceEngineService;
use Illuminate\Console\Command;

class ResetDemoCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'gaschi:reset-demo {--force : Force the operation to run when in production}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Reset database, seed knowledge base & admin account, and populate 10 demo consultation histories';

    /**
     * Execute the console command.
     */
    public function handle(InferenceEngineService $inferenceEngine): int
    {
        $this->info('Menjalankan migrate:fresh --seed...');

        $this->call('migrate:fresh', [
            '--seed' => true,
            '--force' => (bool) $this->option('force'),
        ]);

        $courses = Course::all()->keyBy('code');
        $interests = Interest::all()->keyBy('name');

        $aiId = $courses->get('IF101')?->id;
        $rplId = $courses->get('IF102')?->id;
        $netId = $courses->get('IF103')?->id;
        $algoId = $courses->get('IF104')?->id;

        $dsId = $interests->get('Data Science')?->id;
        $webId = $interests->get('Web Development')?->id;
        $secId = $interests->get('Cyber Security')?->id;

        if (! $aiId || ! $rplId || ! $netId || ! $algoId || ! $dsId || ! $webId || ! $secId) {
            $this->error('Data master Course/Interest tidak lengkap setelah seeding.');

            return self::FAILURE;
        }

        $demoProfiles = [
            [
                'user_name' => 'Alya Putri Pratama',
                'user_nim' => '202310370311001',
                'courses' => [$aiId => 'A', $algoId => 'A', $rplId => 'B'],
                'interests' => [$dsId],
                'expert_validation' => 'accurate',
                'expert_notes' => 'Sangat sesuai dengan portofolio riset AI mahasiswa.',
            ],
            [
                'user_name' => 'Bagas Aditya Nugroho',
                'user_nim' => '202310370311002',
                'courses' => [$rplId => 'A', $algoId => 'B', $aiId => 'B'],
                'interests' => [$webId],
                'expert_validation' => 'accurate',
                'expert_notes' => 'Aktif membangun aplikasi web kampus dengan Laravel.',
            ],
            [
                'user_name' => 'Citra Dewi Lestari',
                'user_nim' => '202310370311003',
                'courses' => [$netId => 'A', $rplId => 'B'],
                'interests' => [$secId],
                'expert_validation' => 'accurate',
                'expert_notes' => 'Memiliki sertifikasi dasar jaringan dan keamanan.',
            ],
            [
                'user_name' => 'Dimas Fajar Ramadhan',
                'user_nim' => '202310370311004',
                'courses' => [$aiId => 'A', $algoId => 'B'],
                'interests' => [$dsId],
                'expert_validation' => 'accurate',
                'expert_notes' => 'Nilai algoritma & AI kuat, cocok untuk topik NLP.',
            ],
            [
                'user_name' => 'Eka Wulandari',
                'user_nim' => '202310370311005',
                'courses' => [$rplId => 'A', $algoId => 'A'],
                'interests' => [$webId],
                'expert_validation' => 'accurate',
                'expert_notes' => 'Sesuai arahan dosen pembimbing akademik.',
            ],
            [
                'user_name' => 'Farhan Rizky Maulana',
                'user_nim' => '202310370311006',
                'courses' => [$netId => 'B', $algoId => 'C'],
                'interests' => [$secId],
                'expert_validation' => 'accurate',
                'expert_notes' => 'Cocok mengambil topik keamanan jaringan kampus.',
            ],
            [
                'user_name' => 'Gita Maharani',
                'user_nim' => '202310370311007',
                'courses' => [$aiId => 'B', $algoId => 'B'],
                'interests' => [$dsId],
                'expert_validation' => 'accurate',
                'expert_notes' => 'Direkomendasikan mengambil tugas akhir sistem pakar.',
            ],
            [
                'user_name' => 'Hendra Wijaya',
                'user_nim' => '202310370311008',
                'courses' => [$aiId => 'A', $algoId => 'A'],
                'interests' => [$webId], // Partial match on AI rule
                'expert_validation' => 'inaccurate',
                'expert_notes' => 'Pakar menyarankan Software Engineering karena minat utama di Web.',
            ],
            [
                'user_name' => 'Intan Permata Sari',
                'user_nim' => '202310370311009',
                'courses' => [$rplId => 'B', $algoId => 'B'],
                'interests' => [$webId],
                'expert_validation' => 'pending',
                'expert_notes' => null,
            ],
            [
                'user_name' => 'Joko Susilo',
                'user_nim' => '202310370311010',
                'courses' => [$aiId => 'A', $algoId => 'A'],
                'interests' => [$dsId],
                'expert_validation' => 'pending',
                'expert_notes' => null,
            ],
        ];

        $this->info('Mengisi 10 data sampel consultation_histories...');

        foreach ($demoProfiles as $profile) {
            $factsInput = [
                'courses' => $profile['courses'],
                'interests' => $profile['interests'],
            ];

            $analysis = $inferenceEngine->analyze($factsInput);

            ConsultationHistory::create([
                'user_name' => $profile['user_name'],
                'user_nim' => $profile['user_nim'],
                'facts_input' => $factsInput,
                'recommendation_id' => $analysis['recommendation_id'] ?? null,
                'final_cf' => $analysis['final_cf'] ?? null,
                'reasoning_trace' => $analysis['reasoning_trace'] ?? null,
                'expert_validation' => $profile['expert_validation'],
                'expert_notes' => $profile['expert_notes'],
            ]);
        }

        $this->newLine();
        $this->info('Demo Gaschi siap! Ringkasan:');
        $this->line(' - Admin Login : admin@gaschi.app / password123');
        $this->line(' - Sampel Data : 10 riwayat konsultasi (7 Accurate, 1 Inaccurate, 2 Pending)');

        return self::SUCCESS;
    }
}
