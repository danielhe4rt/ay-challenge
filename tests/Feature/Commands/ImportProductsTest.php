<?php

namespace Tests\Feature\Commands;

use App\Models\Product;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Tests\TestCase;

class ImportProductsTest extends TestCase
{
    use DatabaseMigrations;

    public function testBaseImport()
    {
        // Prepare
        $filePath = $this->app->basePath('tests/Fixtures/Import/base_import.csv');
        $fixture = $this->getFixturesData($filePath);

        // Act
        $this->artisan('import:products', [
            'filePath' => $filePath
        ]);

        // Assert
        $this->assertDatabaseCount('products', 1);
        $this->assertDatabaseHas('products', [
            'name' => $fixture[0]['name']
        ]);
    }

    public function testProductChangedImport()
    {
        // Prepare
        $filePath = $this->app->basePath('tests/Fixtures/Import/product_changed.csv');
        $fixture = $this->getFixturesData($filePath);

        // Act
        $this->artisan('import:products', [
            'filePath' => $filePath
        ]);

        // Assert
        $this->assertDatabaseCount('products', 1);
        $this->assertDatabaseHas('products', [
            'name' => $fixture[1]['name']
        ]);
    }

    public function testOlderProductWillBeDeletedOnImport()
    {
        // Prepare
        Product::factory()->count(10)->create();
        $filePath = $this->app->basePath('tests/Fixtures/Import/product_changed.csv');
        $fixture = $this->getFixturesData($filePath);

        // Act
        $this->artisan('import:products', [
            'filePath' => $filePath
        ]);

        // Assert
        $this->assertDatabaseCount('products', 1);
        $this->assertDatabaseHas('products', [
            'name' => $fixture[1]['name']
        ]);
    }

    public function testProductCanHaveMoreThanOneVariation()
    {
        // Prepare
        $filePath = $this->app->basePath('tests/Fixtures/Import/product_has_variations.csv');

        // Act
        $this->artisan('import:products', [
            'filePath' => $filePath
        ]);

        // Assert
        $this->assertDatabaseCount('products', 1);
        $this->assertDatabaseCount('product_variations', 2);
    }
}
