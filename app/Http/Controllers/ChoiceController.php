<?php

namespace App\Http\Controllers;

use App\Models\Choice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\Finder\Exception\AccessDeniedException;

class ChoiceController extends Controller
{
    public function post(Request $request)
    {
        $user = Auth::user();
        if ($user->role !== 'admin') {
            throw new AccessDeniedException();
        }

        $request->validate([
            'id_poll' => 'required',
            'choices' => 'required|array',
        ]);

        foreach ($request->choices as $choice) {
            Choice::create([
                'id_poll' => $request->id_poll,
                'choice' => $choice,
            ]);
        }

        return response()->json([
            'message' => 'choices creation was successful'
        ], 201);
    }
}
