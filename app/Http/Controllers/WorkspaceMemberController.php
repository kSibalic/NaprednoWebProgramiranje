<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Workspace;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class WorkspaceMemberController extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Workspace $workspace)
    {
        $this->authorize('update', $workspace);

        $validated = $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);

        $user = User::where('email', $validated['email'])->firstOrFail();

        if ($workspace->members()->where('user_id', $user->id)->exists() || $workspace->user_id === $user->id) {
            throw ValidationException::withMessages([
                'email' => ['This user is already a member of the workspace.'],
            ]);
        }

        $workspace->members()->attach($user, ['role' => 'member']);

        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Workspace $workspace, User $member)
    {
        if (!request()->user()->is($member)) {
            $this->authorize('update', $workspace);
        }

        if ($workspace->user_id === $member->id) {
             abort(403, 'The workspace owner cannot leave the workspace.');
        }

        \App\Models\Task::whereIn('project_id', $workspace->projects()->select('id'))
            ->where('user_id', $member->id)
            ->update(['user_id' => null]);

        $workspace->members()->detach($member);

        if (request()->user()->is($member)) {
            return redirect()->route('dashboard');
        }

        return redirect()->back();
    }
}
