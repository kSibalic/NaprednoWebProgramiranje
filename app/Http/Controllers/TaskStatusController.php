<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class TaskStatusController extends Controller
{
    public function store(Request $request, Project $project)
    {
        $this->authorize('update', $project->workspace);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'color' => 'nullable|string',
        ]);

        $project->statuses()->create([
            'name' => $validated['name'],
            'color' => $validated['color'] ?? 'gray',
            'order' => $project->statuses()->max('order') + 100,
        ]);

        return redirect()->back();
    }

    public function destroy(\App\Models\TaskStatus $status)
    {
        $this->authorize('update', $status->project->workspace);

        if ($status->tasks()->count() > 0) {
            return redirect()->back()->withErrors(['error' => 'Cannot delete status with tasks. Move tasks first.']);
        }

        $status->delete();
        return redirect()->back();
    }
}
