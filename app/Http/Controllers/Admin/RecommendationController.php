<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Recommendation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RecommendationController extends Controller
{
    public function index(): View
    {
        $recommendations = Recommendation::withCount('rules')->orderBy('title')->get();

        return view('admin.recommendations.index', compact('recommendations'));
    }

    public function create(): View
    {
        return view('admin.recommendations.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateRecommendation($request);

        Recommendation::create($validated);

        return redirect()
            ->route('admin.recommendations.index')
            ->with('success', 'Rekomendasi konsentrasi berhasil ditambahkan.');
    }

    public function edit(Recommendation $recommendation): View
    {
        return view('admin.recommendations.edit', compact('recommendation'));
    }

    public function update(Request $request, Recommendation $recommendation): RedirectResponse
    {
        $validated = $this->validateRecommendation($request);

        $recommendation->update($validated);

        return redirect()
            ->route('admin.recommendations.index')
            ->with('success', 'Rekomendasi konsentrasi berhasil diperbarui.');
    }

    public function destroy(Recommendation $recommendation): RedirectResponse
    {
        $recommendation->delete();

        return redirect()
            ->route('admin.recommendations.index')
            ->with('success', 'Rekomendasi konsentrasi berhasil dihapus.');
    }

    /**
     * Validate recommendation input and convert thesis examples into an array.
     *
     * @return array<string, mixed>
     */
    private function validateRecommendation(Request $request): array
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'thesis_examples_text' => ['nullable', 'string'],
        ]);

        $lines = preg_split('/\r\n|\r|\n/', (string) ($validated['thesis_examples_text'] ?? ''));
        $examples = array_values(array_filter(array_map('trim', $lines ?: [])));

        return [
            'title' => $validated['title'],
            'description' => $validated['description'],
            'thesis_examples' => $examples,
        ];
    }
}
