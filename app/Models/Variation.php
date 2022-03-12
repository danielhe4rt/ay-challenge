<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Variation extends Model
{
    public $incrementing = false;

    protected $table = 'product_variations';

    protected $fillable = [
        'id', 'ean', 'data'
    ];

    protected $casts = [
        'id' => 'int',
        'data' => 'json'
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
