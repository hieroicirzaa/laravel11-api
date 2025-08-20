<?php

namespace App\Repositories;

use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ProductRepository
{
    public function paginate(array $filters, int $perPage): LengthAwarePaginator
    {
        $query = Product::query()->latest('id');

        if (!empty($filters['search'])) {
            $search = trim($filters['search']);
            $query->where(function ($searchBy) use ($search) {
                $searchBy->where('name', 'like', "%{$search}%")
                    ->orWhere('sku',  'like', "%{$search}%");
            });
        }

        if (isset($filters['min_price'])) {
            $query->where('price', '>=', (float)$filters['min_price']);
        }
        if (isset($filters['max_price'])) {
            $query->where('price', '<=', (float)$filters['max_price']);
        }

        return $query->paginate($perPage)->appends($filters);
    }

    public function create(array $data): Product
    {
        return Product::create($data);
    }

    public function findOrFail(int $id): Product
    {
        return Product::findOrFail($id);
    }

    public function update(Product $product, array $data): Product
    {
        $product->update($data);
        return $product->refresh();
    }

    public function delete(Product $product): void
    {
        $product->delete();
    }
}
