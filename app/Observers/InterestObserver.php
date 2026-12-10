<?php

namespace App\Observers;

use App\Models\Interest;
use App\Services\RuleSyncService;

class InterestObserver
{
    public function __construct(
        private readonly RuleSyncService $ruleSyncService
    ) {}

    /**
     * Handle the Interest "updated" event.
     */
    public function updated(Interest $interest): void
    {
        $this->ruleSyncService->syncAllRules();
    }

    /**
     * Handle the Interest "deleted" event.
     */
    public function deleted(Interest $interest): void
    {
        $this->ruleSyncService->removeInterestFromRules($interest->id);
    }
}
