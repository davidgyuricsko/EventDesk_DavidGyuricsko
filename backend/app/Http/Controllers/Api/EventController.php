<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Event;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $events = Event::where('user_id', $request->user()->id)->get();

        return response()->json($events);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'occurrence' => 'required|date',
            'description' => 'nullable|string'
        ]);

        $event = Event::create([
            'user_id' => $request->user()->id,
            'title' => $request->title,
            'occurrence' => $request->occurrence,
            'description' => $request->description
        ]);

        return response()->json($event);
    }

    public function update(Request $request, $id)
    {
        $event = Event::where('user_id', $request->user()->id)->findOrFail($id);
    
        $request->validate([
            'title' => 'required|string',
            'occurrence' => 'required|date',
            'description' => 'nullable|string'
        ]);
    
        $event->update([
            'title' => $request->title,
            'occurrence' => $request->occurrence,
            'description' => $request->description
        ]);
    
        return response()->json($event);
    }

    public function destroy(Request $request, $id)
    {
        $event = Event::where('user_id', $request->user()->id)->findOrFail($id);

        $event->delete();

        return response()->json([
            'message' => 'Event deleted'
        ]);
    }
}