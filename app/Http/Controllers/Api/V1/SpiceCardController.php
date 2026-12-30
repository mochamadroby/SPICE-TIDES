<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Requests\SpiceCardRequest;
use App\Http\Resources\SpiceCardResource;
use App\Models\SpiceCard;

class SpiceCardController extends CrudController
{
    protected string $model = SpiceCard::class;
    protected string $resource = SpiceCardResource::class;
    protected string $formRequest = SpiceCardRequest::class;
    protected string $param = 'spice_card';
    protected array $filters = ['island_id', 'type'];
    protected array $search = ['name', 'code'];
    protected array $with = ['island'];
}
