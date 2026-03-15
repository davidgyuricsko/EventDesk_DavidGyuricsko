<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SupportRequest;

class SupportRequestController extends Controller
{
    public function index(Request $request)
    {
        return response()->json(
            SupportRequest::with('user')
                ->latest()
                ->get()
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'question' => 'required|string'
        ]);

        $supportRequest = SupportRequest::create([
            'user_id' => $request->user()->id,
            'question' => $request->question,
            'status' => 'open',
            'response' => null
        ]);

        return response()->json($supportRequest, 201);
    }

    public function update(Request $request, $id)
    {
        $supportRequest = SupportRequest::findOrFail($id);

        $request->validate([
            'status' => 'required|string',
            'response' => 'nullable|string'
        ]);

        $supportRequest->update([
            'status' => $request->status,
            'response' => $request->response
        ]);

        return response()->json($supportRequest);
    }

    public function myRequests(Request $request)
    {
        return response()->json(
            SupportRequest::where('user_id', $request->user()->id)
                ->latest()
                ->get()
        );
    }
}