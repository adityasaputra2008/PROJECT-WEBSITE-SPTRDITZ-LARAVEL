<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\Look;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Look
 */
class LookResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $bundleTotal = $this->bundle_total;

        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->description,
            'model_image_url' => $this->model_image_url,
            'is_active' => $this->is_active,
            'products_count' => $this->relationLoaded('products') ? $this->products->count() : 0,
            'bundle_total' => $bundleTotal,
            'formatted_bundle_total' => 'Rp'.number_format($bundleTotal, 0, ',', '.'),
            'products' => ProductResource::collection($this->whenLoaded('products')),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
