<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Requests\ScoreRequest;
use App\Http\Resources\ScoreResource;
use App\Models\Score;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class ScoreController extends CrudController
{
    protected string $model = Score::class;
    protected string $resource = ScoreResource::class;
    protected string $formRequest = ScoreRequest::class;
    protected string $param = 'score';
    protected array $with = ['user', 'roleCard'];
    protected array $filters = ['user_id', 'role_card_id'];

    // Skor selalu dicatat atas nama pemain yang sedang login (dari token), bukan dari isian request.
    protected function prepare(array $data, Request $request, ?Model $record): array
    {
        return $data + ['user_id' => $request->user()->id];
    }
}
