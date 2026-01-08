<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    public $incrementing = false;

    protected $fillable = [
        'id', 'name', 'in_stock', 'price',
    ];

    protected $table = 'products';

    protected $casts = [
        'id' => 'int'
    ];

    public function variations(): HasMany
    {
        return $this->hasMany(Variation::class);
    }
}
