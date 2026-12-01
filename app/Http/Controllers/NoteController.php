<?php

namespace App\Http\Controllers;

use App\Models\Note;
use App\Models\Pregnancy;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NoteController extends Controller
{
    public function index(Pregnancy $pregnancy): View|RedirectResponse
    {
        $this->authorize('view', $pregnancy);

        $notes = $pregnancy->notes()->orderByDesc('note_date')->paginate(15);

        return view('notes.index', compact('pregnancy', 'notes'));
    }

    public function create(Pregnancy $pregnancy): View|RedirectResponse
    {
        $this->authorize('view', $pregnancy);

        return view('notes.create', compact('pregnancy'));
    }

    public function store(Request $request, Pregnancy $pregnancy): RedirectResponse
    {
        $this->authorize('view', $pregnancy);

        $validated = $request->validate([
            'note_date' => ['required', 'date'],
            'title' => ['nullable', 'string', 'max:255'],
            'content' => ['required', 'string', 'max:5000'],
        ]);

        $pregnancy->notes()->create($validated);

        return redirect()->route('pregnancies.notes.index', $pregnancy)->with('success', 'Not eklendi.');
    }

    public function edit(Pregnancy $pregnancy, Note $note): View|RedirectResponse
    {
        $this->authorize('view', $pregnancy);

        if ($note->pregnancy_id !== $pregnancy->id) {
            abort(404);
        }

        return view('notes.edit', compact('pregnancy', 'note'));
    }

    public function update(Request $request, Pregnancy $pregnancy, Note $note): RedirectResponse
    {
        $this->authorize('view', $pregnancy);

        if ($note->pregnancy_id !== $pregnancy->id) {
            abort(404);
        }

        $validated = $request->validate([
            'note_date' => ['required', 'date'],
            'title' => ['nullable', 'string', 'max:255'],
            'content' => ['required', 'string', 'max:5000'],
        ]);

        $note->update($validated);

        return redirect()->route('pregnancies.notes.index', $pregnancy)->with('success', 'Not güncellendi.');
    }

    public function destroy(Pregnancy $pregnancy, Note $note): RedirectResponse
    {
        $this->authorize('view', $pregnancy);

        if ($note->pregnancy_id !== $pregnancy->id) {
            abort(404);
        }

        $note->delete();

        return redirect()->route('pregnancies.notes.index', $pregnancy)->with('success', 'Not silindi.');
    }
}
