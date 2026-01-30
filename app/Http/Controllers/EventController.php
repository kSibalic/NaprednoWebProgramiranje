<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Workspace;
use Illuminate\Http\Request;
use Inertia\Inertia;

class EventController extends Controller
{
    public function index(Workspace $workspace)
    {
        $this->authorize('view', $workspace);

        $events = $workspace->events()
            ->with('user')
            ->get()
            ->map(function ($event) {
                return [
                    'id' => $event->id,
                    'title' => $event->title,
                    'start' => $event->start->format('Y-m-d\TH:i:s'),
                    'end' => $event->end ? $event->end->format('Y-m-d\TH:i:s') : null,
                    'description' => $event->description,
                    'extendedProps' => [
                        'user' => $event->user,
                        'description' => $event->description,
                        'location' => $event->location,
                    ],
                    'backgroundColor' => $event->user_id === auth()->id() ? '#4f46e5' : '#6b7280',
                ];
            });

        return Inertia::render('Workspace/Calendar', [
            'workspace' => $workspace,
            'projects' => $workspace->projects,
            'events' => $events,
        ]);
    }

    public function store(Request $request, Workspace $workspace)
    {
        $this->authorize('update', $workspace);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'start' => 'required|date',
            'end' => 'nullable|date|after_or_equal:start',
            'description' => 'nullable|string',
            'location' => 'nullable|string|max:255',
        ]);

        $workspace->events()->create([
            'user_id' => $request->user()->id,
            'title' => $validated['title'],
            'start' => $validated['start'],
            'end' => $validated['end'],
            'description' => $validated['description'],
            'location' => $validated['location'],
        ]);

        return redirect()->back();
    }

    public function update(Request $request, Event $event)
    {
        $this->authorize('update', $event->workspace);

        $validated = $request->validate([
            'start' => 'nullable|date',
            'end' => 'nullable|date',
            'title' => 'nullable|string',
            'description' => 'nullable|string',
            'location' => 'nullable|string',
        ]);

        $event->update($validated);

        return redirect()->back();
    }

    public function destroy(Event $event)
    {
        $this->authorize('update', $event->workspace);
        $event->delete();
        return redirect()->back();
    }
}
