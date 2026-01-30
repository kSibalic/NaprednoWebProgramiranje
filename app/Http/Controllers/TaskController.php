<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;
use Inertia\Inertia;

class TaskController extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Project $project)
    {
        $this->authorize('view', $project->workspace);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'priority' => 'required|in:low,medium,high',
            'status_id' => 'nullable|exists:task_statuses,id',
            'status' => 'nullable|string',
            'assignee_id' => 'nullable|exists:users,id',
            'time_estimate' => 'nullable|integer|min:0',
        ]);

        $project->tasks()->create([
             'title' => $validated['title'],
             'description' => $validated['description'] ?? null,
             'priority' => $validated['priority'],
             'status_id' => $validated['status_id'] ?? null,
             'status_id' => $validated['status_id'] ?? null,
             'user_id' => $validated['assignee_id'] ?? $request->user()->id,
             'time_estimate' => $validated['time_estimate'] ?? null,
        ]);

        return redirect()->back();
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Task $task)
    {
        $this->authorize('view', $task->project->workspace);

        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'status_id' => 'sometimes|nullable|exists:task_statuses,id',
            'priority' => 'sometimes|in:low,medium,high',
            'assignee_id' => 'sometimes|nullable|exists:users,id',
            'time_estimate' => 'sometimes|nullable|integer|min:0',
            'time_spent' => 'sometimes|integer|min:0',
        ]);

        if (array_key_exists('assignee_id', $validated)) {
             $validated['user_id'] = $validated['assignee_id'];
             unset($validated['assignee_id']);
        }

        $task->update($validated);

        return redirect()->back();
    }

    public function reorder(Request $request)
    {
        $validated = $request->validate([
            'items' => 'required|array',
            'items.*.id' => 'required|exists:tasks,id',
            'items.*.order' => 'required|integer',
            'items.*.status_id' => 'nullable|exists:task_statuses,id',
        ]);

        foreach ($validated['items'] as $item) {
             Task::where('id', $item['id'])->update([
                 'order' => $item['order'],
                 'status_id' => $item['status_id'] ?? null,
             ]);
        }
        
        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {
        $this->authorize('view', $task->project->workspace);
        
        $task->delete();

        return redirect()->back();
    }
}
