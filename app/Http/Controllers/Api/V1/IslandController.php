<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Requests\IslandRequest;
use App\Http\Resources\IslandResource;
use App\Models\Island;

class IslandController extends CrudController
{
    protected string $model = Island::class;
    protected string $resource = IslandResource::class;
    protected string $formRequest = IslandRequest::class;
    protected string $param = 'island';
    protected array $filters = ['level', 'is_active'];
    protected array $search = ['name'];
    protected array $with = ['spiceCards'];
}
