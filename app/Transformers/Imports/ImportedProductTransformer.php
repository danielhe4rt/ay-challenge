<?php

namespace App\Transformers\Imports;

use App\Contracts\Transformers\ArrayTransformerContract;
use Illuminate\Support\Str;

class ImportedProductTransformer implements ArrayTransformerContract
{
    public function handle(array $payload): array
    {
        return [
            'variant_id' => $this->transformVariantIdentifier($payload),
            'product_id' => $this->transformProductIdentifier($payload),
            'ean' => $this->transformBarCode($payload),
            'name' => $this->transformProductName($payload),
            'in_stock' => $this->transformStockAvailability($payload),
            'price' => $this->transformBasePrice($payload),
            'sales_price' => $this->transformSalesPrice($payload),
        ];
    }

    private function transformVariantIdentifier(array $payload): int
    {
        return (int)$payload[0];
    }

    private function transformProductIdentifier(array $payload): int
    {
        return (int)$payload[1];
    }

    private function transformBarCode(array $payload): string
    {
        return $payload[2];
    }

    private function transformProductName(array $payload): string
    {
        return str_replace(['"'], '', $payload[4]);
    }

    private function transformStockAvailability(array $payload): bool
    {
        return Str::contains($payload[12], 'in stock');
    }

    private function transformBasePrice(array $payload): int
    {
        return (int)((float)($payload[166]) * 100);
    }

    private function transformSalesPrice(array $payload): string
    {
        return $payload[167];
    }
}
