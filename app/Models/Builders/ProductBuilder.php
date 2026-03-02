<?php

namespace App\Models\Builders;

use Illuminate\Database\Eloquent\Builder;

class ProductBuilder extends Builder
{
    public function byCategory(int $category): self
    {
        return $this->where('category', $category);
    }

    public function search(string $term): self
    {
        return $this->where(function (self $q) use ($term) {
            $q->where('name', 'like', "%$term%")
                ->orWhere('sku', 'like', "%$term%");
        });
    }
}
