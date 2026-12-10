<?php

namespace App\Http\Controllers;

use App\Models\ConsultationHistory;
use App\Models\Course;
use App\Models\Interest;
use App\Services\InferenceEngineService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class ConsultationController extends Controller
{
    public function __construct(
        private readonly InferenceEngineService $inferenceEngine
    ) {}

    /**
     * Show the consultation input form with available courses and interests.
     */
    public function index(): View
    {
        $courses = Course::orderBy('code')->get();
        $interests = Interest::orderBy('name')->get();

        return view('consultation.form', compact('courses', 'interests'));
    }

    /**
     * Validate user facts, run Forward Chaining inference, store history, and redirect to result.
     */
    public function process(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'user_name' => ['required', 'string', 'max:255'],
            'user_nim' => ['required', 'string', 'max:50'],
            'courses' => ['required', 'array', 'min:1'],
            'courses.*' => ['nullable', 'string', 'in:A,B,C,D,E'],
            'interests' => ['required', 'array', 'min:1'],
            'interests.*' => ['integer', 'exists:interests,id'],
        ]);

        // Keep only courses that have a selected grade.
        $filteredCourses = array_filter(
            $validated['courses'],
            fn (?string $grade): bool => $grade !== null && $grade !== ''
        );

        $factsInput = [
            'courses' => $filteredCourses,
            'interests' => array_map('intval', $validated['interests']),
        ];

        $analysis = $this->inferenceEngine->analyze($factsInput);

        $history = ConsultationHistory::create([
            'user_name' => $validated['user_name'],
            'user_nim' => $validated['user_nim'],
            'facts_input' => $factsInput,
            'recommendation_id' => $analysis['recommendation_id'] ?? null,
            'final_cf' => $analysis['final_cf'] ?? null,
            'reasoning_trace' => $analysis['reasoning_trace'] ?? null,
        ]);

        return redirect()->route('consultation.result', $history->id);
    }

    /**
     * Display the consultation result for a specific history record.
     */
    public function result(int $id): View
    {
        $history = ConsultationHistory::with('recommendation')->findOrFail($id);

        return view('consultation.result', compact('history'));
    }

    /**
     * Export the consultation result and reasoning trace as an academic PDF letter.
     */
    public function exportPdf(int $id): Response
    {
        $history = ConsultationHistory::with('recommendation')->findOrFail($id);
        $courses = Course::all()->keyBy('id');
        $interests = Interest::all()->keyBy('id');

        $pdf = Pdf::loadView('consultation.pdf', compact('history', 'courses', 'interests'))
            ->setPaper('a4', 'portrait');

        $safeNim = preg_replace('/[^A-Za-z0-9_-]/', '_', $history->user_nim) ?: $history->id;

        return $pdf->download("bukti-konsultasi-gaschi-{$safeNim}.pdf");
    }
}
