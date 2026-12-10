<?php

namespace App\Observers;

use App\Models\Rule;
use App\Services\RuleSyncService;

class RuleObserver
{
    public function __construct(
        private readonly RuleSyncService $ruleSyncService
    ) {}

    /**
     * Handle the Rule "saving" event.
     */
    public function saving(Rule $rule): void
    {
        if (! $rule->exists) {
            return;
        }

        $conditionsOrTargetChanged = $rule->isDirty(['conditions', 'recommendation_id']) && ! $rule->isDirty('description');

        if (blank($rule->description) || $conditionsOrTargetChanged) {
            $rule->description = $this->ruleSyncService->generateDescription($rule);
        }
    }

    /**
     * Handle the Rule "created" event so newly assigned ID is used in the generated description.
     */
    public function created(Rule $rule): void
    {
        if (blank($rule->description)) {
            $rule->description = $this->ruleSyncService->generateDescription($rule);
            $rule->saveQuietly();
        }
    }
}
