<?php

namespace App\Console\Commands;

use App\Services\RuleSyncService;
use Illuminate\Console\Command;

class SyncRulesCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'gaschi:sync-rules';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sinkronkan kondisi JSONB dan deskripsi otomatis semua aturan pakar (rules) dengan data terbaru';

    /**
     * Execute the console command.
     */
    public function handle(RuleSyncService $ruleSyncService): int
    {
        $count = $ruleSyncService->syncAllRules();

        $this->info("Berhasil menyinkronkan {$count} aturan pakar (rules).");

        return self::SUCCESS;
    }
}
