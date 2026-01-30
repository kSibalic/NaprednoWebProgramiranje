<?php

namespace App\Http\Controllers;

use App\Models\Workspace;
use Illuminate\Http\Request;
use Inertia\Inertia;

class WorkspaceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return redirect()->route('dashboard');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $workspace = $request->user()->ownedWorkspaces()->create([
            'name' => $validated['name'],
            'personal_team' => false,
        ]);

        $workspace->members()->attach($request->user(), ['role' => 'admin']);

        $request->user()->update(['current_workspace_id' => $workspace->id]);

        return redirect()->route('workspace.show', $workspace);
    }

    /**
     * Display the specified resource.
     */
    public function show(Workspace $workspace)
    {
        $this->authorize('view', $workspace);

        $workspace->load(['projects.tasks.assignee', 'members']);
        
        $projectsWithMembers = $workspace->projects->map(function ($project) {
            $project->active_members = $project->tasks
                ->pluck('assignee')
                ->unique('id')
                ->filter()
                ->values();
            unset($project->tasks);
            return $project;
        });

        request()->user()->update(['current_workspace_id' => $workspace->id]);

        return Inertia::render('Workspace/Show', [
            'workspace' => $workspace,
            'projects' => $projectsWithMembers,
            'members' => $workspace->members,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Workspace $workspace)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Workspace $workspace)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Workspace $workspace)
    {
        $this->authorize('delete', $workspace);

        $workspace->delete();

        return redirect()->route('dashboard');
    }
}
