<?php

namespace App\Http\Controllers;

use App\Models\Choice;
use App\Models\Poll;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\Finder\Exception\AccessDeniedException;

class PollController extends Controller
{
    public function post(Request $request)
    {
        $user = Auth::user();
        if ($user->role !== 'admin') {
            throw new AccessDeniedException();
        }

        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'deadline' => 'required',
            'choices' => 'required|array'
        ]);

        $poll = Poll::create([
            'title' => $request->title,
            'description' => $request->description,
            'deadline' => $request->deadline,
            'created_by' => $user->id
        ]);

        foreach ($request->choices as $choice) {
            Choice::create([
                'id_poll' => $poll->id,
                'choice' => $choice,
            ]);
        }

        return response()->json([
            'message' => 'poll creation was successful'
        ], 201);
    }

    public function get()
    {
        $polls = Poll::select('*')
            ->with(['created_by', 'choices'])
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'polls' => $polls
        ], 200);
    }

    public function getById($id)
    {
        $polls = Poll::where('id', $id)
            ->with(['created_by', 'choices'])
            ->first();

        return response()->json([
            'polls' => $polls
        ], 200);
    }

    public function delete(Request $request)
    {
        $user = Auth::user();
        if ($user->role !== 'admin') {
            throw new AccessDeniedException();
        }
        $poll = Poll::where('id', $request->id)->first();

        if ($poll === null) {
            return response()->json([
                'message' => 'poll is not found'
            ], 404);
        }

        $poll->delete();

        return response()->json([
            'message' => 'poll deleted'
        ], 204);
    }
}
