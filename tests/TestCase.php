<?php

namespace Tests;

use App\Transformers\Imports\ImportedProductTransformer;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication;

    protected function getFixturesData(string $filePath): array
    {
        $result = [];
        $lines = explode("\n",file_get_contents($filePath));

        foreach ($lines as $line) {
            $rawData = explode(';', $line);
            if ($this->hasParseableData($rawData)) {
                continue;
            }
            $result[] = app(ImportedProductTransformer::class)->handle($rawData);
        }
        array_shift($result);

        return $result;
    }

    protected function hasParseableData(array $line): bool
    {
        return count($line) <= 1;
    }
}
