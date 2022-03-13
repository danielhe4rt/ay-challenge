<?php

namespace App\Console\Commands;

use App\Models\Product;
use App\Repositories\ProductRepository;
use App\Transformers\Imports\ImportedProductTransformer;
use App\Transformers\Products\ProductModelTransformer;
use Generator;
use Illuminate\Console\Command;
use Illuminate\Support\Arr;


class ImportProducts extends Command
{
    protected $signature = 'import:products {filePath}';

    protected $description = 'Imports a merchant\'s products into our database for further processing';

    private ProductRepository $productRepository;

    public function __construct(ProductRepository $repository)
    {
        parent::__construct();
        $this->productRepository = $repository;
    }

    public function handle(): int
    {
        $baseMemory = memory_get_usage();
        $this->info('Product Import Script - Init');

        $currentProductIds = [];
        $filePath = $this->argument('filePath');

        foreach ($this->getRawProduct($filePath) as $product) {
            $product = app(ImportedProductTransformer::class)->handle($product);

            $this->handleProduct($product);
            $this->info(sprintf(
                'Product #%s processed successfully. (Memory Usage: %s)',
                $product['product_id'],
                memory_get_usage() - $baseMemory
            ));

            if (!in_array($product['product_id'], $currentProductIds)) {
                $currentProductIds[] = $product['product_id'];
            }
        }

        $this->deleteOutdatedProducts($currentProductIds);
        $this->info(sprintf(
            'Product Import Script - Done (%s product/s on this batch)',
            count($currentProductIds)
        ));
        return self::SUCCESS;
    }

    private function handleProduct(array $productPayload): void
    {
        $product = $this->productRepository->find($productPayload['product_id'], ['variations']);

        $productPayload = app(ProductModelTransformer::class)->handle($productPayload);


        if (!$product) {
            $this->productRepository->create($productPayload);
            return;
        }

        $hasVariation = Arr::first(
            $product->variations->toArray(),
            fn($variation) => $variation['id'] == $productPayload['variation']['id']
        );

        if (!$hasVariation) {
            $this->productRepository->createVariation($product->id, $productPayload['variation']);
            return;
        }
        $this->productRepository->update(
            $product->id,
            $productPayload,
            $this->changedFields($product->toArray(), $productPayload)
        );
    }

    private function changedFields(array $currentProductFields, array $productPayload): array
    {
        $currentProduct = Arr::only($currentProductFields, ['name', 'in_stock', 'price']);
        $payloadProduct = Arr::only($productPayload, ['name', 'in_stock', 'price']);

        $selectedVariation = Arr::first(
            $currentProductFields['variations'],
            fn($variation) => $variation['id'] == $productPayload['variation']['id']
        );
        $currentVariation = Arr::only($selectedVariation, ['name']);
        $variationPayload = Arr::only($productPayload['variation'], ['ean', 'data']);

        return [
            'isProductChanged' => $currentProduct != $payloadProduct,
            'isVariationChanged' => $currentVariation != $variationPayload
        ];
    }

    private function deleteOutdatedProducts(array $products): void
    {
        $this->productRepository->deleteWhereIdsNotIn($products);
    }

    private function getRawProduct($file): Generator
    {
        $fileStream = fopen($file, 'r');
        $header = false;
        try {
            while (($line = fgetcsv($fileStream, 4068, ';'))) {
                if(!$header) {
                    $header = true;
                    continue;
                }
                yield $line;
            }
        } finally {
            fclose($fileStream);
        }
    }
}
