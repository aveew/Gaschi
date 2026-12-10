<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Interest;
use App\Models\Recommendation;
use App\Models\Rule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RuleController extends Controller
{
    public function index(): View
    {
        $rules = Rule::with('recommendation')->orderBy('id')->get();
        $courses = Course::all()->keyBy('id');
        $interests = Interest::all()->keyBy('id');

        return view('admin.rules.index', compact('rules', 'courses', 'interests'));
    }

    public function create(): View
    {
        $courses = Course::orderBy('code')->get();
        $interests = Interest::orderBy('name')->get();
        $recommendations = Recommendation::orderBy('title')->get();

        return view('admin.rules.create', compact('courses', 'interests', 'recommendations'));
    }

    public function store(Request $request): RedirectResponse
    {
        $payload = $this->validateAndFormatRule($request);

        Rule::create($payload);

        return redirect()
            ->route('admin.rules.index')
            ->with('success', 'Aturan pakar baru berhasil ditambahkan.');
    }

    public function edit(Rule $rule): View
    {
        $courses = Course::orderBy('code')->get();
        $interests = Interest::orderBy('name')->get();
        $recommendations = Recommendation::orderBy('title')->get();

        return view('admin.rules.edit', compact('rule', 'courses', 'interests', 'recommendations'));
    }

    public function update(Request $request, Rule $rule): RedirectResponse
    {
        $payload = $this->validateAndFormatRule($request);

        $rule->update($payload);

        return redirect()
            ->route('admin.rules.index')
            ->with('success', 'Aturan pakar berhasil diperbarui.');
    }

    public function destroy(Rule $rule): RedirectResponse
    {
        $rule->delete();

        return redirect()
            ->route('admin.rules.index')
            ->with('success', 'Aturan pakar berhasil dihapus.');
    }

    /**
     * Validate friendly form inputs and convert them into JSONB conditions structure.
     *
     * @return array<string, mixed>
     */
    private function validateAndFormatRule(Request $request): array
    {
        $validated = $request->validate([
            'recommendation_id' => ['required', 'integer', 'exists:recommendations,id'],
            'cf_weight' => ['required', 'numeric', 'min:0.01', 'max:1'],
            'description' => ['nullable', 'string'],
            'required_courses' => ['nullable', 'array'],
            'required_courses.*.course_id' => ['nullable', 'integer', 'exists:courses,id'],
            'required_courses.*.min_grade' => ['nullable', 'string', 'in:A,B,C,D'],
            'required_interests' => ['nullable', 'array'],
            'required_interests.*' => ['integer', 'exists:interests,id'],
        ]);

        // Deduplicate by course_id and drop incomplete rows.
        $courseRequirements = [];
        foreach ($validated['required_courses'] ?? [] as $row) {
            if (! empty($row['course_id']) && ! empty($row['min_grade'])) {
                $courseId = (int) $row['course_id'];
                $courseRequirements[$courseId] = [
                    'course_id' => $courseId,
                    'min_grade' => strtoupper($row['min_grade']),
                ];
            }
        }

        $interestRequirements = array_values(array_unique(array_map(
            'intval',
            $validated['required_interests'] ?? []
        )));

        if ($courseRequirements === [] && $interestRequirements === []) {
            back()->withErrors([
                'required_courses' => 'Pilih minimal satu syarat mata kuliah atau minat bidang.',
            ])->throwResponse();
        }

        return [
            'recommendation_id' => (int) $validated['recommendation_id'],
            'cf_weight' => (float) $validated['cf_weight'],
            'description' => $validated['description'] ?? null,
            'conditions' => [
                'required_courses' => array_values($courseRequirements),
                'required_interests' => $interestRequirements,
            ],
        ];
    }
}
