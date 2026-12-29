<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Requests\ShipCardRequest;
use App\Http\Resources\ShipCardResource;
use App\Models\ShipCard;

class ShipCardController extends CrudController
{
    protected string $model = ShipCard::class;
    protected string $resource = ShipCardResource::class;
    protected string $formRequest = ShipCardRequest::class;
    protected string $param = 'ship_card';
    protected array $filters = ['category'];
    protected array $search = ['name', 'code'];
    protected array $with = [];
}
