<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Requests\RoleCardRequest;
use App\Http\Resources\RoleCardResource;
use App\Models\RoleCard;

class RoleCardController extends CrudController
{
    protected string $model = RoleCard::class;
    protected string $resource = RoleCardResource::class;
    protected string $formRequest = RoleCardRequest::class;
    protected string $param = 'role_card';
    protected array $filters = [];
    protected array $search = ['name', 'code'];
    protected array $with = [];
}
