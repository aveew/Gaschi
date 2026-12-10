<?php

namespace Tests\Unit;

use App\Models\Course;
use App\Models\Interest;
use App\Models\Recommendation;
use App\Models\Rule;
use App\Services\InferenceEngineService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InferenceEngineServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_returns_recommendation_and_thesis_examples_when_rule_premises_match(): void
    {
        $ai = Course::create(['name' => 'Kecerdasan Buatan', 'code' => 'IF101']);
        $algo = Course::create(['name' => 'Struktur Data', 'code' => 'IF104']);
        $ds = Interest::create(['name' => 'Data Science', 'description' => 'AI & Data']);

        $rec = Recommendation::create([
            'title' => 'Konsentrasi AI',
            'thesis_examples' => ['Skripsi AI 1', 'Skripsi AI 2'],
            'description' => 'Fokus AI',
        ]);

        Rule::create([
            'conditions' => [
                'required_courses' => [
                    ['course_id' => $ai->id, 'min_grade' => 'B'],
                    ['course_id' => $algo->id, 'min_grade' => 'B'],
                ],
                'required_interests' => [$ds->id],
            ],
            'recommendation_id' => $rec->id,
            'cf_weight' => 0.90,
            'description' => 'Rule AI',
        ]);

        $service = new InferenceEngineService();
        $result = $service->analyze([
            'courses' => [
                $ai->id => 'A',
                $algo->id => 'A',
            ],
            'interests' => [$ds->id],
        ]);

        $this->assertNotNull($result);
        $this->assertSame($rec->id, $result['recommendation_id']);
        $this->assertSame('Konsentrasi AI', $result['title']);
        $this->assertSame(['Skripsi AI 1', 'Skripsi AI 2'], $result['thesis_examples']);
        $this->assertEqualsWithDelta(0.90, $result['final_cf'], 0.0001);
        $this->assertFalse($result['is_partial_match']);
        $this->assertSame('exact_match', $result['reasoning_trace']['mode']);
        $this->assertCount(1, $result['reasoning_trace']['rules']);
    }

    public function test_returns_partial_match_when_over_50_percent_premises_are_met(): void
    {
        $ai = Course::create(['name' => 'Kecerdasan Buatan', 'code' => 'IF101']);
        $algo = Course::create(['name' => 'Struktur Data', 'code' => 'IF104']);
        $ds = Interest::create(['name' => 'Data Science', 'description' => 'AI & Data']);

        $rec = Recommendation::create([
            'title' => 'Konsentrasi AI',
            'thesis_examples' => ['Skripsi AI 1'],
            'description' => 'Fokus AI',
        ]);

        Rule::create([
            'conditions' => [
                'required_courses' => [
                    ['course_id' => $ai->id, 'min_grade' => 'B'],
                    ['course_id' => $algo->id, 'min_grade' => 'B'],
                ],
                'required_interests' => [$ds->id],
            ],
            'recommendation_id' => $rec->id,
            'cf_weight' => 0.90,
        ]);

        $service = new InferenceEngineService();
        // 2 out of 3 conditions met = 66.67% (> 50%)
        $result = $service->analyze([
            'courses' => [
                $ai->id => 'A',
                $algo->id => 'C',
            ],
            'interests' => [$ds->id],
        ]);

        $this->assertNotNull($result);
        $this->assertTrue($result['is_partial_match']);
        $this->assertSame('partial_match', $result['reasoning_trace']['mode']);
        $this->assertGreaterThan(50.0, $result['match_percentage']);
    }

    public function test_returns_null_when_minimum_grade_or_interest_is_not_met(): void
    {
        $ai = Course::create(['name' => 'Kecerdasan Buatan', 'code' => 'IF101']);
        $ds = Interest::create(['name' => 'Data Science', 'description' => 'AI & Data']);

        $rec = Recommendation::create([
            'title' => 'Konsentrasi AI',
            'thesis_examples' => ['Skripsi AI 1'],
            'description' => 'Fokus AI',
        ]);

        Rule::create([
            'conditions' => [
                'required_courses' => [
                    ['course_id' => $ai->id, 'min_grade' => 'B'],
                ],
                'required_interests' => [$ds->id],
            ],
            'recommendation_id' => $rec->id,
            'cf_weight' => 0.90,
        ]);

        $service = new InferenceEngineService();

        // Grade C < min_grade B
        $lowGrade = $service->analyze([
            'courses' => [$ai->id => 'C'],
            'interests' => [$ds->id],
        ]);
        $this->assertNull($lowGrade);

        // Missing required interest
        $missingInterest = $service->analyze([
            'courses' => [$ai->id => 'A'],
            'interests' => [],
        ]);
        $this->assertNull($missingInterest);
    }

    public function test_combines_certainty_factors_when_multiple_rules_match_same_recommendation(): void
    {
        $rpl = Course::create(['name' => 'Rekayasa Perangkat Lunak', 'code' => 'IF102']);
        $web = Interest::create(['name' => 'Web Development', 'description' => 'Web']);

        $rec = Recommendation::create([
            'title' => 'Konsentrasi Software Engineering',
            'thesis_examples' => ['Skripsi SE 1'],
            'description' => 'Fokus SE',
        ]);

        Rule::create([
            'conditions' => [
                'required_courses' => [['course_id' => $rpl->id, 'min_grade' => 'B']],
                'required_interests' => [],
            ],
            'recommendation_id' => $rec->id,
            'cf_weight' => 0.60,
        ]);

        Rule::create([
            'conditions' => [
                'required_courses' => [],
                'required_interests' => [$web->id],
            ],
            'recommendation_id' => $rec->id,
            'cf_weight' => 0.50,
        ]);

        $service = new InferenceEngineService();
        $result = $service->analyze([
            'courses' => [$rpl->id => 'A'],
            'interests' => [$web->id],
        ]);

        // CF_combined = 0.60 + 0.50 * (1 - 0.60) = 0.80
        $this->assertNotNull($result);
        $this->assertEqualsWithDelta(0.80, $result['final_cf'], 0.0001);
        $this->assertCount(2, $result['matched_rules']);
    }
}
