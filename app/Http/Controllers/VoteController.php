<?php

namespace App\Http\Controllers;

use App\Models\Division;
use App\Models\Poll;
use App\Models\Vote;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\Finder\Exception\AccessDeniedException;

class VoteController extends Controller
{
    public function post(Request $request)
    {
        $user = Auth::user();
        if ($user->role !== 'user') {
            throw new AccessDeniedException('only user!');
        }

        $request->validate([
            'id_poll' => 'required',
            'id_choice' => 'required',
        ]);

        $isTwice = Vote::where('id_user', $user->id)
            ->where('id_poll', $request->id_poll)
            ->exists();
        if ($isTwice) {
            return response()->json([
                'message' => 'only one vote!'
            ], 403);
        }

        $poll = Poll::where('id', $request->id_poll)
            ->with('choices')
            ->first();

        $isChoiceExist = $poll->choices->contains('id', $request->id_choice);
        if (!$isChoiceExist) {
            return response()->json([
                'message' => 'in this poll, the choice is not found'
            ], 404);
        }

        Vote::create([
            'id_choice' => $request->id_choice,
            'id_user' => $user->id,
            'id_poll' => $request->id_poll,
            'id_division' => $user->id_division,
        ]);

        return response()->json([
            'message' => 'voting success'
        ], 201);
    }

    public function getResult(Request $request)
    {
        $request->validate([
            'id_poll' => 'required'
        ]);

        $division = Division::all();
        $votings = [];

        foreach ($division as $d) {
            $vote = Vote::where('id_division', $d['id'])
                ->where('id_poll', $request->id_poll)
                ->get();
            $votings[] = [
                'id_division' => $d['id'],
                'vote' => $vote
            ];
        }

        $points = [];
        foreach ($votings as $vote) {
            $totalVote = $vote['vote']->count();

            foreach ($vote['vote'] as $choiceVote) {
                $points[] = [
                    'id_choice' => $choiceVote->id_choice,
                    'poin' => 1 / $totalVote
                ];
            }
        }

        $groupByChoice = collect($points)->groupBy('id_choice');
        $sumPersentagePoints = $groupByChoice->map(fn($items) => $items->sum('poin') / $division->count() * 100);

        $result = [];
        foreach($sumPersentagePoints as $key => $value){
            $result [] = [
                'id_choice' => $key,
                'persentage' => $value,
            ];
        }

        return response()->json([
            $result
        ], 200);
    }
}
