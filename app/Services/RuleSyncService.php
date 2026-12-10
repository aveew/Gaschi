<?php

namespace App\Services;

use App\Models\Course;
use App\Models\Interest;
use App\Models\Recommendation;
use App\Models\Rule;
use Illuminate\Support\Collection;

class RuleSyncService
{
    /**
     * Generate a standardized human-readable description for a Rule
     * based on its latest courses, interests, and target recommendation.
     */
    public function generateDescription(
        Rule $rule,
        ?Collection $coursesById = null,
        ?Collection $interestsById = null,
        ?Collection $recommendationsById = null
    ): string {
        $courses = $coursesById ?? Course::all()->keyBy('id');
        $interests = $interestsById ?? Interest::all()->keyBy('id');

        $recommendation = $recommendationsById
            ? $recommendationsById->get((int) $rule->recommendation_id)
            : Recommendation::find($rule->recommendation_id);

        $ruleCode = $rule->id
            ? 'R-'.str_pad((string) $rule->id, 2, '0', STR_PAD_LEFT)
            : 'R-BARU';

        $conditions = $rule->conditions ?? [];
        $courseParts = [];

        foreach ($conditions['required_courses'] ?? [] as $req) {
            $courseId = (int) ($req['course_id'] ?? 0);
            $minGrade = strtoupper(trim((string) ($req['min_grade'] ?? 'D')));
            $course = $courses->get($courseId);

            if ($course) {
                $courseParts[] = "{$course->name} >= {$minGrade}";
            }
        }

        $interestParts = [];
        foreach ($conditions['required_interests'] ?? [] as $interestId) {
            $interest = $interests->get((int) $interestId);
            if ($interest) {
                $interestParts[] = $interest->name;
            }
        }

        $recTitle = $recommendation?->title ?? 'Konsentrasi Terkait';

        if ($courseParts !== [] && $interestParts !== []) {
            return sprintf(
                'Aturan %s: Nilai %s, serta minat %s mengarah ke %s.',
                $ruleCode,
                implode(', ', $courseParts),
                implode(', ', $interestParts),
                $recTitle
            );
        }

        if ($courseParts !== []) {
            return sprintf(
                'Aturan %s: Nilai %s mengarah ke %s.',
                $ruleCode,
                implode(', ', $courseParts),
                $recTitle
            );
        }

        if ($interestParts !== []) {
            return sprintf(
                'Aturan %s: Minat %s mengarah ke %s.',
                $ruleCode,
                implode(', ', $interestParts),
                $recTitle
            );
        }

        return sprintf('Aturan %s: Mengarah ke %s.', $ruleCode, $recTitle);
    }

    /**
     * Clean stale course/interest IDs from all rules and refresh descriptions quietly.
     */
    public function syncAllRules(): int
    {
        $courses = Course::all()->keyBy('id');
        $interests = Interest::all()->keyBy('id');
        $recommendations = Recommendation::all()->keyBy('id');

        $rules = Rule::all();
        $synced = 0;

        foreach ($rules as $rule) {
            $conditions = $rule->conditions ?? [];

            $cleanedCourses = array_values(array_filter(
                $conditions['required_courses'] ?? [],
                fn (array $req): bool => $courses->has((int) ($req['course_id'] ?? 0))
            ));

            $cleanedInterests = array_values(array_filter(
                array_map('intval', $conditions['required_interests'] ?? []),
                fn (int $interestId): bool => $interests->has($interestId)
            ));

            $rule->conditions = [
                'required_courses' => $cleanedCourses,
                'required_interests' => $cleanedInterests,
            ];
            $rule->description = $this->generateDescription($rule, $courses, $interests, $recommendations);
            $rule->saveQuietly();
            $synced++;
        }

        return $synced;
    }

    /**
     * Remove a deleted course_id from all rules' JSONB conditions and refresh descriptions quietly.
     */
    public function removeCourseFromRules(int $courseId): void
    {
        $courses = Course::all()->keyBy('id');
        $interests = Interest::all()->keyBy('id');
        $recommendations = Recommendation::all()->keyBy('id');

        foreach (Rule::all() as $rule) {
            $conditions = $rule->conditions ?? [];
            $originalCourses = $conditions['required_courses'] ?? [];

            $filteredCourses = array_values(array_filter(
                $originalCourses,
                fn (array $req): bool => (int) ($req['course_id'] ?? 0) !== $courseId
            ));

            if (count($filteredCourses) === count($originalCourses)) {
                continue;
            }

            $conditions['required_courses'] = $filteredCourses;
            $rule->conditions = $conditions;
            $rule->description = $this->generateDescription($rule, $courses, $interests, $recommendations);
            $rule->saveQuietly();
        }
    }

    /**
     * Remove a deleted interest_id from all rules' JSONB conditions and refresh descriptions quietly.
     */
    public function removeInterestFromRules(int $interestId): void
    {
        $courses = Course::all()->keyBy('id');
        $interests = Interest::all()->keyBy('id');
        $recommendations = Recommendation::all()->keyBy('id');

        foreach (Rule::all() as $rule) {
            $conditions = $rule->conditions ?? [];
            $originalInterests = array_map('intval', $conditions['required_interests'] ?? []);

            $filteredInterests = array_values(array_filter(
                $originalInterests,
                fn (int $id): bool => $id !== $interestId
            ));

            if (count($filteredInterests) === count($originalInterests)) {
                continue;
            }

            $conditions['required_interests'] = $filteredInterests;
            $rule->conditions = $conditions;
            $rule->description = $this->generateDescription($rule, $courses, $interests, $recommendations);
            $rule->saveQuietly();
        }
    }
}
