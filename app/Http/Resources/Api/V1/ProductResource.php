<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'sku' => $this->sku,
            'short_description' => $this->short_description,
            'description' => $this->description,
            'price' => (float) $this->price,
            'compare_at_price' => $this->compare_at_price ? (float) $this->compare_at_price : null,
            'stock' => $this->stock,
            'is_featured' => (bool) $this->is_featured,
            'is_new' => (bool) $this->is_new,
            'material' => $this->material,
            'dimensions' => $this->dimensions,
            'care_instructions' => $this->care_instructions,
            'primary_image_url' => $this->primary_image_url,
            'images' => $this->whenLoaded('images', fn () => $this->images->map(fn ($img) => [
                'id' => $img->id,
                'url' => $img->image_path,
                'alt_text' => $img->alt_text,
                'is_primary' => (bool) $img->is_primary,
            ])->values()),
            'category' => new CategoryResource($this->whenLoaded('category')),
        ];
    }
}
