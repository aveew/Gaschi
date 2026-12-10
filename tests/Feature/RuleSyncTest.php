<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Interest;
use App\Models\Recommendation;
use App\Models\Rule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RuleSyncTest extends TestCase
{
    use RefreshDatabase;

    public function test_rule_observer_auto_generates_description_when_empty(): void
    {
        $course = Course::create(['code' => 'IF101', 'name' => 'Expert System']);
        $interest = Interest::create(['name' => 'Artificial Intelligence', 'description' => 'AI']);
        $rec = Recommendation::create(['title' => 'Konsentrasi AI & Data Science', 'description' => 'AI']);

        $rule = Rule::create([
            'conditions' => [
                'required_courses' => [['course_id' => $course->id, 'min_grade' => 'B']],
                'required_interests' => [$interest->id],
            ],
            'recommendation_id' => $rec->id,
            'cf_weight' => 0.90,
            'description' => null,
        ]);

        $rule->refresh();
        $expectedCode = 'R-'.str_pad((string) $rule->id, 2, '0', STR_PAD_LEFT);

        $this->assertSame(
            "Aturan {$expectedCode}: Nilai Expert System >= B, serta minat Artificial Intelligence mengarah ke Konsentrasi AI & Data Science.",
            $rule->description
        );
    }

    public function test_updating_and_deleting_course_auto_syncs_rules(): void
    {
        $course1 = Course::create(['code' => 'IF101', 'name' => 'Kecerdasan Buatan']);
        $course2 = Course::create(['code' => 'IF104', 'name' => 'Graphic Computer']);
        $interest = Interest::create(['name' => 'Data Science', 'description' => 'DS']);
        $rec = Recommendation::create(['title' => 'Konsentrasi AI', 'description' => 'AI']);

        $rule = Rule::create([
            'conditions' => [
                'required_courses' => [
                    ['course_id' => $course1->id, 'min_grade' => 'B'],
                    ['course_id' => $course2->id, 'min_grade' => 'B'],
                ],
                'required_interests' => [$interest->id],
            ],
            'recommendation_id' => $rec->id,
            'cf_weight' => 0.90,
        ]);

        // Update course1 name -> CourseObserver::updated -> syncAllRules
        $course1->update(['name' => 'Expert System']);

        $rule->refresh();
        $this->assertStringContainsString('Expert System >= B', $rule->description);
        $this->assertStringNotContainsString('Kecerdasan Buatan', $rule->description);

        // Delete course2 -> CourseObserver::deleted -> removeCourseFromRules
        $course2->delete();

        $rule->refresh();
        $this->assertCount(1, $rule->conditions['required_courses']);
        $this->assertSame($course1->id, $rule->conditions['required_courses'][0]['course_id']);
        $this->assertStringNotContainsString('Graphic Computer', $rule->description);
    }

    public function test_updating_and_deleting_interest_auto_syncs_rules(): void
    {
        $course = Course::create(['code' => 'IF103', 'name' => 'Jaringan Komputer']);
        $interest = Interest::create(['name' => 'Cyber Security', 'description' => 'Sec']);
        $rec = Recommendation::create(['title' => 'Konsentrasi Jaringan', 'description' => 'Net']);

        $rule = Rule::create([
            'conditions' => [
                'required_courses' => [['course_id' => $course->id, 'min_grade' => 'B']],
                'required_interests' => [$interest->id],
            ],
            'recommendation_id' => $rec->id,
            'cf_weight' => 0.88,
        ]);

        $interest->update(['name' => 'Network Defense']);
        $rule->refresh();
        $this->assertStringContainsString('Network Defense', $rule->description);

        $interest->delete();
        $rule->refresh();
        $this->assertSame([], $rule->conditions['required_interests']);
        $this->assertStringNotContainsString('Network Defense', $rule->description);
    }

    public function test_updating_recommendation_title_auto_syncs_rules(): void
    {
        $course = Course::create(['code' => 'IF102', 'name' => 'Rekayasa Perangkat Lunak']);
        $rec = Recommendation::create(['title' => 'Konsentrasi Software Engineering', 'description' => 'SE']);

        $rule = Rule::create([
            'conditions' => [
                'required_courses' => [['course_id' => $course->id, 'min_grade' => 'B']],
                'required_interests' => [],
            ],
            'recommendation_id' => $rec->id,
            'cf_weight' => 0.85,
        ]);

        $rec->update(['title' => 'Konsentrasi Rekayasa Perangkat Lunak']);
        $rule->refresh();
        $this->assertStringContainsString('Konsentrasi Rekayasa Perangkat Lunak', $rule->description);
    }

    public function test_gaschi_sync_rules_command_runs_successfully(): void
    {
        $course = Course::create(['code' => 'IF101', 'name' => 'Kecerdasan Buatan']);
        $rec = Recommendation::create(['title' => 'Konsentrasi AI', 'description' => 'AI']);

        Rule::create([
            'conditions' => [
                'required_courses' => [['course_id' => $course->id, 'min_grade' => 'B']],
                'required_interests' => [],
            ],
            'recommendation_id' => $rec->id,
            'cf_weight' => 0.90,
            'description' => 'Deskripsi lama manual',
        ]);

        $this->artisan('gaschi:sync-rules')
            ->assertExitCode(0);

        $rule = Rule::firstOrFail();
        $this->assertStringContainsString('Nilai Kecerdasan Buatan >= B mengarah ke Konsentrasi AI.', $rule->description);
    }
}
