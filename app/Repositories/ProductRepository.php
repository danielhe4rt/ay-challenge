<?php

namespace App\Repositories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class ProductRepository
{
    private Product $model;

    public function __construct()
    {
        $this->model = new Product();
    }

    public function find(string $id, array $relations = []): ?Model
    {
        return $this->model
            ->with($relations)
            ->find($id);
    }

    public function create(array $productPayload): Model|Builder
    {
        $product = $this->model->create($productPayload);
        $product->variations()->create($productPayload['variation']);
        return $product;
    }

    public function update(int $id, array $productPayload, array $rules): Model|Builder
    {
        $model = $this->model->find($id);

        if ($rules['isProductChanged']) {
            $model->update($productPayload);
        }

        if ($rules['isVariationChanged']) {
            $model->variations()
                ->find($productPayload['variation']['id'])
                ->update($productPayload['variation']);
        }

        return $model->refresh();
    }

    public function deleteWhereIdsNotIn(array $productsIds): void
    {
        Product::query()
            ->whereNotIn('id', $productsIds)
            ->chunk(
                1000,
                fn(Collection $products) => $products->each(
                    fn($product) => $product->delete()
                )
            );
    }

    public function createVariation(int $productId, array $variationPayload)
    {
        return $this->model
            ->find($productId)
            ->variations()
            ->create($variationPayload);
    }
}
