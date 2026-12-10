<?php

namespace App\Services;

use App\Models\Course;
use App\Models\Interest;
use App\Models\Rule;
use Illuminate\Support\Collection;

class InferenceEngineService
{
    /**
     * Grade hierarchy mapping for comparing minimum course grade requirements.
     *
     * @var array<string, int>
     */
    private const GRADE_RANKS = [
        'A' => 4,
        'B' => 3,
        'C' => 2,
        'D' => 1,
        'E' => 0,
    ];

    /**
     * Minimum match percentage required for partial-matching fallback.
     */
    private const PARTIAL_MATCH_THRESHOLD = 50.0;

    /**
     * Run Forward Chaining inference with Certainty Factor scoring,
     * Explanation Facility (reasoning_trace), and partial-matching fallback.
     *
     * Expected $userInput structure:
     * [
     *     'courses' => [course_id => 'A'|'B'|'C'|'D', ...], // or [['course_id' => 1, 'grade' => 'A'], ...]
     *     'interests' => [interest_id, ...],
     * ]
     *
     * @param  array<string, mixed>  $userInput
     * @return array<string, mixed>|null
     */
    public function analyze(array $userInput): ?array
    {
        $userCourses = $this->normalizeCourseGrades($userInput['courses'] ?? []);
        $userInterests = $this->normalizeInterests($userInput['interests'] ?? []);

        // Preload course and interest labels for human-readable reasoning traces.
        $courseLabels = Course::all()->keyBy('id');
        $interestLabels = Interest::all()->keyBy('id');

        // 1. Load all rules along with their target recommendation.
        /** @var Collection<int, Rule> $rules */
        $rules = Rule::with('recommendation')->orderBy('id')->get();

        // Full-match candidates grouped by recommendation_id.
        $candidates = [];
        // Partial-match candidates (> 50% premises met) used only if no rule matches 100%.
        $partialCandidates = [];
        // Detailed trace of every evaluated rule for the Explanation Facility.
        $ruleTraces = [];

        // 2. Evaluate every rule's JSONB conditions against user facts (Forward Chaining).
        foreach ($rules as $rule) {
            if (! $rule->recommendation) {
                continue;
            }

            $conditions = $rule->conditions ?? [];
            $evaluation = $this->evaluateRulePremises(
                $conditions,
                $userCourses,
                $userInterests,
                $courseLabels,
                $interestLabels
            );

            $totalConditions = $evaluation['total_conditions'];
            $matchedCount = $evaluation['matched_count'];
            $matchPercentage = $totalConditions > 0
                ? round(($matchedCount / $totalConditions) * 100, 2)
                : 0.0;

            $isFullMatch = $totalConditions > 0 && $matchedCount === $totalConditions;
            $isPartialMatch = ! $isFullMatch && $matchPercentage > self::PARTIAL_MATCH_THRESHOLD;

            $evidenceCf = $this->calculateEvidenceCf($conditions['required_courses'] ?? [], $userCourses);
            $rawRuleCf = max(0.0, min(1.0, (float) $rule->cf_weight * $evidenceCf));
            $effectiveCf = $isFullMatch
                ? $rawRuleCf
                : round($rawRuleCf * ($matchPercentage / 100.0), 4);

            $status = $isFullMatch ? 'matched' : ($isPartialMatch ? 'partial' : 'unmatched');

            $ruleTraces[] = [
                'rule_id' => $rule->id,
                'rule_code' => 'R'.$rule->id,
                'rule_description' => $rule->description ?: "Aturan R{$rule->id}",
                'target_recommendation' => $rule->recommendation->title,
                'status' => $status,
                'matched_conditions' => $matchedCount,
                'total_conditions' => $totalConditions,
                'match_percentage' => $matchPercentage,
                'matched_facts' => $evaluation['matched_facts'],
                'missing_facts' => $evaluation['missing_facts'],
                'cf_weight' => round((float) $rule->cf_weight, 4),
                'evidence_cf' => round($evidenceCf, 4),
                'rule_cf' => round($effectiveCf, 4),
                'if_then' => sprintf(
                    'IF (%s) THEN %s',
                    implode(' AND ', array_merge($evaluation['matched_facts'], $evaluation['missing_facts'])) ?: 'Tanpa syarat',
                    $rule->recommendation->title
                ),
            ];

            if ($isFullMatch) {
                $recId = $rule->recommendation_id;

                if (! isset($candidates[$recId])) {
                    $candidates[$recId] = [
                        'recommendation' => $rule->recommendation,
                        'final_cf' => $rawRuleCf,
                        'matched_rules' => [$rule->id],
                    ];
                } else {
                    // Combine CFs for the same conclusion: CF1 + CF2 * (1 - CF1).
                    $existingCf = $candidates[$recId]['final_cf'];
                    $candidates[$recId]['final_cf'] = $existingCf + $rawRuleCf * (1.0 - $existingCf);
                    $candidates[$recId]['matched_rules'][] = $rule->id;
                }
            } elseif ($isPartialMatch) {
                $partialCandidates[] = [
                    'recommendation' => $rule->recommendation,
                    'final_cf' => $effectiveCf,
                    'match_percentage' => $matchPercentage,
                    'matched_rules' => [$rule->id],
                    'missing_facts' => $evaluation['missing_facts'],
                ];
            }
        }

        // 3. Prefer 100% matched rules.
        if ($candidates !== []) {
            usort($candidates, fn (array $a, array $b): int => $b['final_cf'] <=> $a['final_cf']);
            $best = $candidates[0];

            return [
                'recommendation' => $best['recommendation'],
                'recommendation_id' => $best['recommendation']->id,
                'title' => $best['recommendation']->title,
                'description' => $best['recommendation']->description,
                'thesis_examples' => $best['recommendation']->thesis_examples ?? [],
                'final_cf' => round($best['final_cf'], 4),
                'cf_percentage' => round($best['final_cf'] * 100, 2),
                'matched_rules' => $best['matched_rules'],
                'is_partial_match' => false,
                'match_percentage' => 100.0,
                'partial_note' => null,
                'reasoning_trace' => [
                    'mode' => 'exact_match',
                    'summary' => sprintf(
                        'Ditemukan kecocokan penuh (100%%) pada %d aturan untuk %s.',
                        count($best['matched_rules']),
                        $best['recommendation']->title
                    ),
                    'rules' => $ruleTraces,
                ],
            ];
        }

        // 4. Fallback: use highest-scoring partial match (> 50%) as an alternative recommendation.
        if ($partialCandidates !== []) {
            usort($partialCandidates, function (array $a, array $b): int {
                $cmp = $b['match_percentage'] <=> $a['match_percentage'];

                return $cmp !== 0 ? $cmp : ($b['final_cf'] <=> $a['final_cf']);
            });

            $bestPartial = $partialCandidates[0];
            $partialNote = sprintf(
                'Rekomendasi alternatif (kecocokan %.1f%%): beberapa prasyarat belum terpenuhi (%s).',
                $bestPartial['match_percentage'],
                implode('; ', $bestPartial['missing_facts'])
            );

            return [
                'recommendation' => $bestPartial['recommendation'],
                'recommendation_id' => $bestPartial['recommendation']->id,
                'title' => $bestPartial['recommendation']->title,
                'description' => $bestPartial['recommendation']->description,
                'thesis_examples' => $bestPartial['recommendation']->thesis_examples ?? [],
                'final_cf' => round($bestPartial['final_cf'], 4),
                'cf_percentage' => round($bestPartial['final_cf'] * 100, 2),
                'matched_rules' => $bestPartial['matched_rules'],
                'is_partial_match' => true,
                'match_percentage' => $bestPartial['match_percentage'],
                'partial_note' => $partialNote,
                'reasoning_trace' => [
                    'mode' => 'partial_match',
                    'summary' => $partialNote,
                    'rules' => $ruleTraces,
                ],
            ];
        }

        // 5. Return null when neither exact match nor > 50% partial match is found.
        return null;
    }

    /**
     * Evaluate all course and interest premises of a rule and collect trace details.
     *
     * @param  array<string, mixed>  $conditions
     * @param  array<int, string>  $userCourses
     * @param  array<int, int>  $userInterests
     * @param  Collection<int, Course>  $courseLabels
     * @param  Collection<int, Interest>  $interestLabels
     * @return array{
     *     total_conditions: int,
     *     matched_count: int,
     *     matched_facts: list<string>,
     *     missing_facts: list<string>
     * }
     */
    private function evaluateRulePremises(
        array $conditions,
        array $userCourses,
        array $userInterests,
        Collection $courseLabels,
        Collection $interestLabels
    ): array {
        $matchedFacts = [];
        $missingFacts = [];
        $totalConditions = 0;
        $matchedCount = 0;

        foreach ($conditions['required_courses'] ?? [] as $requirement) {
            $totalConditions++;
            $courseId = (int) ($requirement['course_id'] ?? 0);
            $minGrade = strtoupper(trim((string) ($requirement['min_grade'] ?? 'D')));
            $course = $courseLabels->get($courseId);
            $courseName = $course ? "{$course->code} {$course->name}" : "Mata Kuliah #{$courseId}";

            if (! isset($userCourses[$courseId])) {
                $missingFacts[] = "{$courseName} minimal {$minGrade} (belum diisi)";
                continue;
            }

            $userGrade = $userCourses[$courseId];
            $userRank = self::GRADE_RANKS[$userGrade] ?? -1;
            $minRank = self::GRADE_RANKS[$minGrade] ?? 0;

            if ($userRank >= $minRank) {
                $matchedCount++;
                $matchedFacts[] = "{$courseName} nilai {$userGrade} >= {$minGrade}";
            } else {
                $missingFacts[] = "{$courseName} nilai {$userGrade} < {$minGrade}";
            }
        }

        foreach ($conditions['required_interests'] ?? [] as $interestId) {
            $totalConditions++;
            $id = (int) $interestId;
            $interest = $interestLabels->get($id);
            $interestName = $interest ? $interest->name : "Minat #{$id}";

            if (in_array($id, $userInterests, true)) {
                $matchedCount++;
                $matchedFacts[] = "Minat {$interestName} dipilih";
            } else {
                $missingFacts[] = "Minat {$interestName} belum dipilih";
            }
        }

        return [
            'total_conditions' => $totalConditions,
            'matched_count' => $matchedCount,
            'matched_facts' => $matchedFacts,
            'missing_facts' => $missingFacts,
        ];
    }

    /**
     * Compute the user's evidence certainty factor from matched course grades.
     *
     * @param  array<int, array<string, mixed>>  $requiredCourses
     * @param  array<int, string>  $userCourses
     */
    private function calculateEvidenceCf(array $requiredCourses, array $userCourses): float
    {
        if ($requiredCourses === []) {
            return 1.0;
        }

        $totalScore = 0.0;
        $count = 0;

        foreach ($requiredCourses as $requirement) {
            $courseId = (int) ($requirement['course_id'] ?? 0);
            $grade = $userCourses[$courseId] ?? 'E';
            $rank = self::GRADE_RANKS[$grade] ?? 0;

            // Normalize rank (A=4 -> 1.0, B=3 -> 0.75, C=2 -> 0.50, D=1 -> 0.25).
            $totalScore += $rank / 4.0;
            $count++;
        }

        return $count > 0 ? $totalScore / $count : 1.0;
    }

    /**
     * Normalize course grades into [course_id => 'A'|'B'|'C'|'D'|'E'].
     *
     * @param  array<int|string, mixed>  $courses
     * @return array<int, string>
     */
    private function normalizeCourseGrades(array $courses): array
    {
        $normalized = [];

        foreach ($courses as $key => $value) {
            if (is_array($value) && isset($value['course_id'], $value['grade'])) {
                $normalized[(int) $value['course_id']] = strtoupper(trim((string) $value['grade']));
            } elseif (is_string($value)) {
                $normalized[(int) $key] = strtoupper(trim($value));
            }
        }

        return $normalized;
    }

    /**
     * Normalize selected interest IDs into a unique list of integers.
     *
     * @param  array<int, int|string>  $interests
     * @return array<int, int>
     */
    private function normalizeInterests(array $interests): array
    {
        return array_values(array_unique(array_map('intval', $interests)));
    }
}
