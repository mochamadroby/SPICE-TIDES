<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Requests\ArMarkerLogRequest;
use App\Http\Resources\ArMarkerLogResource;
use App\Models\ArMarkerLog;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class ArMarkerLogController extends CrudController
{
    protected string $model = ArMarkerLog::class;
    protected string $resource = ArMarkerLogResource::class;
    protected string $formRequest = ArMarkerLogRequest::class;
    protected string $param = 'ar_marker_log';
    protected array $filters = ['island_id', 'marker_code'];
    protected array $with = ['island'];

    protected function query(Request $request): Builder
    {
        return ArMarkerLog::query()->when(! $request->user()->isAdmin(), fn ($q) => $q->where('user_id', $request->user()->id));
    }

    protected function record(Request $request): Model
    {
        $log = parent::record($request);
        abort_unless($request->user()->isAdmin() || (int) $log->user_id === $request->user()->id, 403);

        return $log;
    }

    protected function prepare(array $data, Request $request, ?Model $record): array
    {
        if (! $record) {
            // Guests may scan; a valid token attaches the log to that user.
            $data['user_id'] = $request->user('sanctum')?->id;
            $data['device'] = substr((string) $request->userAgent(), 0, 255);
            $data['scanned_at'] = now();
        }

        return $data;
    }
}
