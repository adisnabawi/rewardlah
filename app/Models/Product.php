<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

/**
 * company_id is intentionally not fillable: it is always set from the signed-in admin.
 */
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

    /**
     * The shared catalogue plus the company's own products.
     */
    public function scopeVisibleTo(Builder $query, int $companyId): void
    {
        $query->where(fn (Builder $q) => $q->whereNull('company_id')->orWhere('company_id', $companyId));
    }

    public function imageUrl(): string
    {
        // Catalogue images live in public/img; uploaded ones on the public disk.
        if (str_starts_with($this->image, '/')) {
            return asset(ltrim($this->image, '/'));
        }

        return Storage::disk('public')->url($this->image);
    }
}
