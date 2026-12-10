<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ConsultationHistory;
use App\Models\Course;
use App\Models\Interest;
use App\Models\Recommendation;
use App\Models\Rule;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard with expert system statistics and accuracy metrics.
     */
    public function index(): View
    {
        $totalConsultations = ConsultationHistory::count();
        $totalRules = Rule::count();
        $totalCourses = Course::count();
        $totalInterests = Interest::count();
        $totalRecommendations = Recommendation::count();

        $accurateCount = ConsultationHistory::where('expert_validation', 'accurate')->count();
        $inaccurateCount = ConsultationHistory::where('expert_validation', 'inaccurate')->count();
        $pendingCount = ConsultationHistory::where('expert_validation', 'pending')->count();
        $validatedCount = $accurateCount + $inaccurateCount;
        $accuracyRate = $validatedCount > 0
            ? round(($accurateCount / $validatedCount) * 100, 1)
            : null;

        $distribution = ConsultationHistory::query()
            ->select('recommendation_id', DB::raw('COUNT(*) as total'))
            ->whereNotNull('recommendation_id')
            ->groupBy('recommendation_id')
            ->with('recommendation')
            ->orderByDesc('total')
            ->get();

        $recentConsultations = ConsultationHistory::with('recommendation')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalConsultations',
            'totalRules',
            'totalCourses',
            'totalInterests',
            'totalRecommendations',
            'accurateCount',
            'inaccurateCount',
            'pendingCount',
            'validatedCount',
            'accuracyRate',
            'distribution',
            'recentConsultations'
        ));
    }

    /**
     * Export the entire Knowledge Base (Facts, Rules, Recommendations, and Accuracy Summary) to PDF.
     */
    public function exportKb(): Response
    {
        $courses = Course::orderBy('code')->get();
        $courseMap = $courses->keyBy('id');
        $interests = Interest::orderBy('name')->get();
        $interestMap = $interests->keyBy('id');
        $recommendations = Recommendation::orderBy('title')->get();
        $rules = Rule::with('recommendation')->orderBy('id')->get();

        $totalConsultations = ConsultationHistory::count();
        $accurateCount = ConsultationHistory::where('expert_validation', 'accurate')->count();
        $inaccurateCount = ConsultationHistory::where('expert_validation', 'inaccurate')->count();
        $pendingCount = ConsultationHistory::where('expert_validation', 'pending')->count();
        $validatedCount = $accurateCount + $inaccurateCount;
        $accuracyRate = $validatedCount > 0
            ? round(($accurateCount / $validatedCount) * 100, 1)
            : null;

        $pdf = Pdf::loadView('admin.export-kb-pdf', compact(
            'courses',
            'courseMap',
            'interests',
            'interestMap',
            'recommendations',
            'rules',
            'totalConsultations',
            'accurateCount',
            'inaccurateCount',
            'pendingCount',
            'validatedCount',
            'accuracyRate'
        ))->setPaper('a4', 'portrait');

        return $pdf->download('dokumentasi-basis-pengetahuan-gaschi.pdf');
    }
}
