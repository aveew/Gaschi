<?php

namespace App\Observers;

use App\Models\Course;
use App\Services\RuleSyncService;

class CourseObserver
{
    public function __construct(
        private readonly RuleSyncService $ruleSyncService
    ) {}

    /**
     * Handle the Course "updated" event.
     */
    public function updated(Course $course): void
    {
        $this->ruleSyncService->syncAllRules();
    }

    /**
     * Handle the Course "deleted" event.
     */
    public function deleted(Course $course): void
    {
        $this->ruleSyncService->removeCourseFromRules($course->id);
    }
}
