<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ConsultationHistory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HistoryController extends Controller
{
    /**
     * List consultation histories with quick expert validation controls.
     */
    public function index(Request $request): View
    {
        $status = $request->string('status')->toString();

        $query = ConsultationHistory::with('recommendation')->latest();

        if (in_array($status, ['pending', 'accurate', 'inaccurate'], true)) {
            $query->where('expert_validation', $status);
        }

        $histories = $query->paginate(15)->withQueryString();

        return view('admin.histories.index', compact('histories', 'status'));
    }

    /**
     * Save expert validation status ('accurate' or 'inaccurate') and optional notes.
     */
    public function validateResult(Request $request, ConsultationHistory $history): RedirectResponse
    {
        $validated = $request->validate([
            'expert_validation' => ['required', 'string', 'in:pending,accurate,inaccurate'],
            'expert_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $history->update($validated);

        $label = match ($validated['expert_validation']) {
            'accurate' => 'Sesuai (Accurate)',
            'inaccurate' => 'Tidak Sesuai (Inaccurate)',
            default => 'Pending',
        };

        return back()->with('success', "Validasi konsultasi #{$history->id} diperbarui menjadi {$label}.");
    }
}
