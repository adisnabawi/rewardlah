<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'redeem_points', 'price', 'description', 'image'])]
class Product extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'redeem_points' => 'float',
            'price' => 'float',
        ];
    }
}
