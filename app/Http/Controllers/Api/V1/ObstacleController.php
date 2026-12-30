<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Requests\ObstacleRequest;
use App\Http\Resources\ObstacleResource;
use App\Models\Obstacle;

class ObstacleController extends CrudController
{
    protected string $model = Obstacle::class;
    protected string $resource = ObstacleResource::class;
    protected string $formRequest = ObstacleRequest::class;
    protected string $param = 'obstacle';
    protected array $search = ['name', 'counter'];
}
