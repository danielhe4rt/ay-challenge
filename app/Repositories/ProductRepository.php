<?php

namespace App\Repositories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class ProductRepository
{
    private Builder $model;

    public function __construct()
    {
        $this->model = Product::query();
    }

    public function find(string $id, string $column = 'id'): ?Model
    {
        return $this->model
            ->where($column, '=', $id)
            ->first();
    }

    public function create(array $productPayload): Model|Builder
    {
        return $this->model->create($productPayload);
    }

    public function update(array $productPayload, mixed $id, string $column = 'id'): bool
    {
        return $this->model
            ->where($column, '=', $id)
            ->update($productPayload);
    }

    public function deleteWhereIdsNotIn(array $productsIds, string $column = 'id'): bool
    {
        return $this->model
            ->whereNotIn($column, $productsIds)
            ->delete();
    }
}
