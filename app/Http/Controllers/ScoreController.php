<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ScoreController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:50',
            'time' => 'required|integer',
            'mode' => 'required|in:easy,hard',
        ]);

        $score = Score::create($validated);

        return response()->json(['message' => 'Score saved', 'id' => $score->id], 201);
    }

    public function index()
    {
        $scores = Score::orderBy('time', 'asc')->get(); 
        return view('score.index', compact('score'));
    }
}
