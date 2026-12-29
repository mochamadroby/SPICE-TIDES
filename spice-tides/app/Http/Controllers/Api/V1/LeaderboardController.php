<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Score;
use App\Support\ApiResponse;
use Illuminate\Http\Request;

class LeaderboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $scores = Score::with(['user', 'roleCard'])
            ->when($request->query('period') === 'week', fn ($q) => $q->where('created_at', '>=', now()->startOfWeek()))
            ->orderByDesc('points')->orderBy('created_at')->take(10)->get();

        // Only public fields: never expose e-mail addresses here.
        return ApiResponse::ok($scores->map(fn (Score $s) => [
            'id' => $s->id,
            'player' => $s->user->name,
            'role' => $s->roleCard?->name,
            'points' => $s->points,
            'date' => $s->created_at->locale('id')->translatedFormat('d M Y'),
        ]), 'Papan peringkat.');
    }
}
