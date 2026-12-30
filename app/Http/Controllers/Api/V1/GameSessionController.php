<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Requests\GameSessionRequest;
use App\Http\Resources\GameSessionResource;
use App\Models\GameSession;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class GameSessionController extends CrudController
{
    protected string $model = GameSession::class;
    protected string $resource = GameSessionResource::class;
    protected string $formRequest = GameSessionRequest::class;
    protected string $param = 'game_session';
    protected array $filters = ['status', 'island_id'];
    protected array $with = ['island'];

    // Players see only their own sessions; admins see all.
    protected function query(Request $request): Builder
    {
        return GameSession::query()->when(! $request->user()->isAdmin(), fn ($q) => $q->where('user_id', $request->user()->id));
    }

    protected function record(Request $request): Model
    {
        $session = parent::record($request);
        abort_unless($request->user()->isAdmin() || (int) $session->user_id === $request->user()->id, 403);

        return $session;
    }

    protected function prepare(array $data, Request $request, ?Model $record): array
    {
        if (! $record) {
            $data['user_id'] = $request->user()->id;
        }

        $status = $data['status'] ?? null;

        if ($status === 'playing' && ! $record?->started_at) {
            $data['started_at'] = now();
        }

        if ($status === 'finished' && ! $record?->finished_at) {
            $data['finished_at'] = now();
        }

        return $data;
    }
}
