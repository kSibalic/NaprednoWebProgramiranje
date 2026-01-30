<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Workspace;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ProjectController extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Workspace $workspace)
    {
        $this->authorize('update', $workspace);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $project = $workspace->projects()->create($validated);

        $defaults = [
            ['name' => 'To Do', 'slug' => 'todo', 'order' => 100, 'is_default' => true],
            ['name' => 'In Progress', 'slug' => 'in_progress', 'order' => 200],
            ['name' => 'Done', 'slug' => 'done', 'order' => 300, 'is_done' => true],
        ];
        
        foreach ($defaults as $status) {
            $project->statuses()->create([
                'name' => $status['name'],
                'order' => $status['order'],
                'is_default' => $status['is_default'] ?? false,
                'is_done' => $status['is_done'] ?? false,
            ]);
        }

        return redirect()->back();
    }

    /**
     * Display the specified resource.
     */
    public function show(Project $project)
    {
        $this->authorize('view', $project->workspace);



        $project->load(['tasks.assignee', 'tasks.comments.user', 'tasks.tags', 'tasks.status', 'workspace.projects', 'workspace.members', 'workspace.owner', 'statuses']);

        return Inertia::render('Project/Show', [
            'project' => $project,
            'tasks' => $project->tasks()
                ->with(['assignee', 'comments.user', 'tags', 'status'])
                ->orderBy('order')
                ->get(),
            'statuses' => $project->statuses,
            'workspace' => $project->workspace,
            'projects' => $project->workspace->projects,
            'members' => $project->workspace->members->merge([$project->workspace->owner]),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Project $project)
    {
        $this->authorize('update', $project->workspace);

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'icon' => 'nullable|string|max:255',
        ]);

        $project->update($validated);

        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project)
    {
        $this->authorize('delete', $project->workspace);

        $workspaceId = $project->workspace_id;
        $project->delete();

        return redirect()->route('workspace.show', $workspaceId);
    }
}
