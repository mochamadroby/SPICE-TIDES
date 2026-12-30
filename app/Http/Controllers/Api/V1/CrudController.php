<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Support\ApiResponse;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

abstract class CrudController extends Controller
{
    protected string $model;
    protected string $resource;
    protected string $formRequest;
    protected string $param;
    protected array $with = [];
    protected array $filters = [];
    protected array $search = [];

    public function index(Request $request): JsonResponse
    {
        $query = $this->query($request)->with($this->with);

        foreach ($this->filters as $column) {
            if (is_string($value = $request->query($column)) && $value !== '') {
                $query->where($column, $value);
            }
        }

        if ($this->search && is_string($term = $request->query('q')) && $term !== '') {
            $query->where(function (Builder $q) use ($term) {
                foreach ($this->search as $column) {
                    $q->orWhere($column, 'like', "%{$term}%");
                }
            });
        }

        $page = $query->orderBy('id')->paginate(max(1, min($request->integer('per_page', 15), 50)));

        return ApiResponse::ok($this->resource::collection($page->getCollection())->resolve($request), 'Data berhasil diambil.', 200, [
            'current_page' => $page->currentPage(),
            'per_page' => $page->perPage(),
            'total' => $page->total(),
            'last_page' => $page->lastPage(),
        ]);
    }

    public function show(Request $request): JsonResponse
    {
        return $this->respond($request, $this->record($request), 'Detail data.');
    }

    public function store(Request $request): JsonResponse
    {
        $data = app($this->formRequest)->validated(); // resolving the FormRequest runs validation
        $record = $this->model::create($this->prepare($data, $request, null));

        return $this->respond($request, $record->refresh(), 'Data berhasil dibuat.', 201);
    }

    public function update(Request $request): JsonResponse
    {
        $record = $this->record($request);
        $data = app($this->formRequest)->validated();
        $record->update($this->prepare($data, $request, $record));

        return $this->respond($request, $record->refresh(), 'Data berhasil diperbarui.');
    }

    public function destroy(Request $request): JsonResponse
    {
        $this->record($request)->delete();

        return ApiResponse::ok(null, 'Data berhasil dihapus.');
    }

    protected function query(Request $request): Builder
    {
        return $this->model::query();
    }

    protected function prepare(array $data, Request $request, ?Model $record): array
    {
        return $data;
    }

    protected function record(Request $request): Model
    {
        return $request->route($this->param);
    }

    protected function respond(Request $request, Model $record, string $message, int $status = 200): JsonResponse
    {
        return ApiResponse::ok((new $this->resource($record->load($this->with)))->resolve($request), $message, $status);
    }
}
