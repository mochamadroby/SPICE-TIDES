<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Requests\PreOrderRequest;
use App\Http\Resources\PreOrderResource;
use App\Models\PreOrder;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class PreOrderController extends CrudController
{
    protected string $model = PreOrder::class;
    protected string $resource = PreOrderResource::class;
    protected string $formRequest = PreOrderRequest::class;
    protected string $param = 'pre_order';
    protected array $filters = ['status'];
    protected array $search = ['name', 'email'];

    // Pesanan terbaru tampil paling atas di daftar admin.
    protected function query(Request $request): Builder
    {
        return PreOrder::query()->reorder()->latest('id');
    }
}
