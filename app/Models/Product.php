<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'price',
        'category',
        'color',
        'image',
        'stock',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'stock' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function getImageUrlAttribute(): ?string
    {
        $image = trim((string) $this->image);

        if ($image === '') {
            return null;
        }

        // Uploaded images in Laravel storage.
        if (str_starts_with($image, 'products/')) {
            if (!Storage::disk('public')->exists($image)) {
                return null;
            }

            return asset('storage/' . $image);
        }

        // Default images in public/assets/images.
        $imagePath = public_path('assets/images/' . $image);

        if (!is_file($imagePath)) {
            return null;
        }

        return asset('assets/images/' . $image);
    }
}
