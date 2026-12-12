<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreNotebookRequest;
use App\Http\Requests\UpdateNotebookRequest;
use App\Models\Note;
use App\Models\Notebook;
use Illuminate\Http\RedirectResponse;

class NotebookController extends Controller
{
    /**
     * Store a newly created notebook in storage.
     */
    public function store(StoreNotebookRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        auth()->user()->notebooks()->create([
            'name' => $validated['name'],
            'color' => $validated['color'] ?? 'indigo',
            'icon' => $validated['icon'] ?? 'folder',
        ]);

        return redirect()
            ->back()
            ->with('status', 'Notebook created successfully!');
    }

    /**
     * Update the specified notebook in storage.
     */
    public function update(UpdateNotebookRequest $request, Notebook $notebook): RedirectResponse
    {
        $validated = $request->validated();

        $notebook->update([
            'name' => $validated['name'],
            'color' => $validated['color'] ?? $notebook->color,
            'icon' => $validated['icon'] ?? $notebook->icon,
        ]);

        return redirect()
            ->back()
            ->with('status', 'Notebook updated successfully!');
    }

    /**
     * Remove the specified notebook from storage.
     */
    public function destroy(Notebook $notebook): RedirectResponse
    {
        $this->authorize('delete', $notebook);

        Note::where('notebook_id', $notebook->id)->update(['notebook_id' => null]);
        $notebook->delete();

        return redirect()
            ->route('notes.index')
            ->with('status', 'Notebook deleted successfully.');
    }
}
