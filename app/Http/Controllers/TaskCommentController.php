<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskCommentController extends Controller
{
    public function store(Request $request, Task $task)
    {
        $this->authorize('view', $task->project->workspace);

        $validated = $request->validate([
            'content' => 'required|string',
        ]);

        $task->comments()->create([
            'user_id' => $request->user()->id,
            'content' => $validated['content'],
        ]);

        return redirect()->back();
    }

    public function destroy(\App\Models\Comment $comment)
    {
        if ($comment->user_id !== auth()->id()) {
            abort(403, 'Unauthorized');
        }

        $comment->delete();
        return redirect()->back();
    }
}
