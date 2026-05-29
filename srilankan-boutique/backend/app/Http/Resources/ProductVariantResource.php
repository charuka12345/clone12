<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ProductVariantResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'price' => $this->price,
            'stock_quantity' => $this->stock_quantity,
            'sku' => $this->sku,
            'color' => [
                'id' => $this->color?->id,
                'name' => $this->color?->name,
                'hex_code' => $this->color?->hex_code,
            ],
            'size' => [
                'id' => $this->size?->id,
                'name' => $this->size?->name,
                'code' => $this->size?->code,
            ],
        ];
    }
}