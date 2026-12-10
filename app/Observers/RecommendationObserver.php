<?php

namespace App\Observers;

use App\Models\Recommendation;
use App\Services\RuleSyncService;

class RecommendationObserver
{
    public function __construct(
        private readonly RuleSyncService $ruleSyncService
    ) {}

    /**
     * Handle the Recommendation "updated" event.
     */
    public function updated(Recommendation $recommendation): void
    {
        $this->ruleSyncService->syncAllRules();
    }
}
