<?php

namespace App\Transformers\Products;

use App\Contracts\Transformers\ArrayTransformerContract;

class ProductModelTransformer implements ArrayTransformerContract
{
    public function handle(array $payload): array
    {
        return [
            'id' => $payload['product_id'],
            'name' => $payload['name'],
            'in_stock' => $payload['in_stock'],
            'price' => $payload['price'],
            'variation' => [
                'id' => $payload['variant_id'],
                'ean' => $payload['ean'],
                'data' => json_encode($payload)
            ]
        ];
    }
}
