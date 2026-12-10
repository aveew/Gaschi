<?php

namespace Tests\Feature;

use App\Models\ConsultationHistory;
use App\Models\Course;
use App\Models\Interest;
use App\Services\InferenceEngineService;
use Database\Seeders\ExpertSystemSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InferenceEngineTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(ExpertSystemSeeder::class);
    }

    public function test_perfect_match_for_ai_concentration(): void
    {
        $ai = Course::where('code', 'IF101')->firstOrFail();
        $algo = Course::where('code', 'IF104')->firstOrFail();
        $ds = Interest::where('name', 'Data Science')->firstOrFail();

        $service = app(InferenceEngineService::class);
        $result = $service->analyze([
            'courses' => [
                $ai->id => 'A',
                $algo->id => 'A',
            ],
            'interests' => [$ds->id],
        ]);

        $this->assertNotNull($result);
        $this->assertSame('Konsentrasi AI', $result['title']);
        $this->assertFalse($result['is_partial_match']);
        $this->assertSame(100.0, $result['match_percentage']);
        $this->assertEqualsWithDelta(0.90, $result['final_cf'], 0.0001);
        $this->assertSame('exact_match', $result['reasoning_trace']['mode']);
    }

    public function test_perfect_match_for_software_engineering_concentration(): void
    {
        $rpl = Course::where('code', 'IF102')->firstOrFail();
        $algo = Course::where('code', 'IF104')->firstOrFail();
        $web = Interest::where('name', 'Web Development')->firstOrFail();

        $service = app(InferenceEngineService::class);
        $result = $service->analyze([
            'courses' => [
                $rpl->id => 'A',
                $algo->id => 'A',
            ],
            'interests' => [$web->id],
        ]);

        $this->assertNotNull($result);
        $this->assertSame('Konsentrasi Software Engineering', $result['title']);
        $this->assertFalse($result['is_partial_match']);
        $this->assertSame(100.0, $result['match_percentage']);
        $this->assertEqualsWithDelta(0.85, $result['final_cf'], 0.0001);
        $this->assertSame('exact_match', $result['reasoning_trace']['mode']);
    }

    public function test_perfect_match_for_network_concentration(): void
    {
        $net = Course::where('code', 'IF103')->firstOrFail();
        $sec = Interest::where('name', 'Cyber Security')->firstOrFail();

        $service = app(InferenceEngineService::class);
        $result = $service->analyze([
            'courses' => [
                $net->id => 'A',
            ],
            'interests' => [$sec->id],
        ]);

        $this->assertNotNull($result);
        $this->assertSame('Konsentrasi Jaringan', $result['title']);
        $this->assertFalse($result['is_partial_match']);
        $this->assertSame(100.0, $result['match_percentage']);
        $this->assertEqualsWithDelta(0.88, $result['final_cf'], 0.0001);
        $this->assertSame('exact_match', $result['reasoning_trace']['mode']);
    }

    public function test_partial_match_when_grades_meet_requirements_but_interest_does_not_match(): void
    {
        $ai = Course::where('code', 'IF101')->firstOrFail();
        $algo = Course::where('code', 'IF104')->firstOrFail();
        $web = Interest::where('name', 'Web Development')->firstOrFail();

        $service = app(InferenceEngineService::class);
        // Rule AI requires IF101 >= B, IF104 >= B, and Data Science interest (2/3 = 66.67% > 50%).
        $result = $service->analyze([
            'courses' => [
                $ai->id => 'A',
                $algo->id => 'A',
            ],
            'interests' => [$web->id],
        ]);

        $this->assertNotNull($result);
        $this->assertSame('Konsentrasi AI', $result['title']);
        $this->assertTrue($result['is_partial_match']);
        $this->assertSame('partial_match', $result['reasoning_trace']['mode']);
        $this->assertGreaterThan(50.0, $result['match_percentage']);
        $this->assertLessThan(100.0, $result['match_percentage']);
    }

    public function test_no_match_with_all_d_grades_and_empty_interests_handled_gracefully(): void
    {
        $courses = Course::all();
        $allDGrades = [];
        foreach ($courses as $course) {
            $allDGrades[$course->id] = 'D';
        }

        // 1. Service returns null gracefully.
        $service = app(InferenceEngineService::class);
        $result = $service->analyze([
            'courses' => $allDGrades,
            'interests' => [],
        ]);

        $this->assertNull($result);

        // 2. HTTP flow handles a non-matching consultation without 500 error.
        $web = Interest::where('name', 'Web Development')->firstOrFail();
        $response = $this->post(route('consultation.process'), [
            'user_name' => 'Mahasiswa Uji',
            'user_nim' => '20260001',
            'courses' => $allDGrades,
            'interests' => [$web->id],
        ]);

        $history = ConsultationHistory::latest('id')->firstOrFail();
        $response->assertRedirect(route('consultation.result', $history->id));
        $this->assertNull($history->recommendation_id);

        $resultPage = $this->get(route('consultation.result', $history->id));
        $resultPage->assertOk();
        $resultPage->assertSee('Belum Ada Aturan yang Terpenuhi');
    }
}
