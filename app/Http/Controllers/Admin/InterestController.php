<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Interest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InterestController extends Controller
{
    public function index(): View
    {
        $interests = Interest::orderBy('name')->get();

        return view('admin.interests.index', compact('interests'));
    }

    public function create(): View
    {
        return view('admin.interests.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        Interest::create($validated);

        return redirect()
            ->route('admin.interests.index')
            ->with('success', 'Minat bidang berhasil ditambahkan.');
    }

    public function edit(Interest $interest): View
    {
        return view('admin.interests.edit', compact('interest'));
    }

    public function update(Request $request, Interest $interest): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        $interest->update($validated);

        return redirect()
            ->route('admin.interests.index')
            ->with('success', 'Minat bidang berhasil diperbarui.');
    }

    public function destroy(Interest $interest): RedirectResponse
    {
        $interest->delete();

        return redirect()
            ->route('admin.interests.index')
            ->with('success', 'Minat bidang berhasil dihapus.');
    }
}
