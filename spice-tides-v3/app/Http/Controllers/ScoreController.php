<?php

namespace App\Http\Controllers;

use App\Models\RoleCard;
use App\Models\Score;
use Illuminate\Http\Request;

class ScoreController extends Controller
{
    public function play()
    {
        return view('play', ['roles' => RoleCard::orderBy('sort')->get()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'points' => ['required', 'integer', 'between:0,60'],
            'role_card_id' => ['nullable', 'exists:role_cards,id'],
        ]);

        Score::create($data + ['user_id' => $request->user()->id]);

        return redirect()->route('leaderboard');
    }
}
