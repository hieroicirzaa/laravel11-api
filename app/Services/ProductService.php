<?php

namespace App\Services;

use App\Http\Resources\ProductResource;
use App\Repositories\ProductRepository;
use App\Helpers\ResponseHelper;
use Illuminate\Http\Request;

class ProductService
{
    public function __construct(private ProductRepository $products) {}

    public function list(Request $request, int $perPage)
    {
        $paginator = $this->products->paginate($request->all(), $perPage);
        return ResponseHelper::paginated($paginator, ProductResource::collection($paginator));
    }

    public function create(array $data)
    {
        $product = $this->products->create($data);
        return ResponseHelper::success(new ProductResource($product), 'Created', 201);
    }

    public function detail(int $id)
    {
        $product = $this->products->findOrFail($id);
        return ResponseHelper::success(new ProductResource($product));
    }

    public function update(int $id, array $data)
    {
        $product = $this->products->findOrFail($id);
        $product = $this->products->update($product, $data);
        return ResponseHelper::success(new ProductResource($product), 'Updated');
    }

    public function delete(int $id)
    {
        $product = $this->products->findOrFail($id);
        $this->products->delete($product);
        return ResponseHelper::success(null, 'Deleted', 204);
    }
}
