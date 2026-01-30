<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        
        $user->load(['ownedWorkspaces', 'workspaces']);

        return Inertia::render('Dashboard', [
            'ownedWorkspaces' => $user->ownedWorkspaces,
            'memberWorkspaces' => $user->workspaces,
            'currentWorkspaceId' => $user->current_workspace_id,
        ]);
    }
}
