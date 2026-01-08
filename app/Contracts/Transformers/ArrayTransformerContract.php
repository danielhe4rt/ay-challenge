<?php

namespace App\Contracts\Transformers;

interface ArrayTransformerContract
{
    public function handle(array $payload): array;
}
