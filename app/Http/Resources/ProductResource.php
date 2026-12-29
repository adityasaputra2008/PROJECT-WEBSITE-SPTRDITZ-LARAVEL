<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Product
 */
class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->description,
            'price' => (float) $this->price,
            'compare_at_price' => $this->compare_at_price !== null ? (float) $this->compare_at_price : null,
            'has_discount' => $this->has_discount,
            'discount_percent' => $this->discount_percent,
            'category' => $this->category,
            'color' => $this->color,
            'stock' => $this->stock,
            'stock_status' => $this->stock_status,
            'tier_label' => $this->tier_label,
            'is_new' => (bool) $this->is_new,
            'badges' => $this->display_badges,
            'is_active' => $this->is_active,
            'image_url' => $this->image_url,
            'image_back_url' => $this->image_back_url,
            'model_3d_url' => $this->model_3d_url,
            'has_3d_model' => $this->model_3d_url !== null,
            'material_tags' => is_array($this->material_tags) ? array_values($this->material_tags) : [],
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
