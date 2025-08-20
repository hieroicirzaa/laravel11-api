<?php

namespace App\Http\Controllers;

use App\Http\Requests\Product\StoreProductRequest;
use App\Http\Requests\Product\UpdateProductRequest;
use App\Services\ProductService;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function __construct(private ProductService $service) {}

    public function index(Request $request)
    {
        $perPage = $this->perPage($request);
        return $this->service->list($request, $perPage);
    }

    public function store(StoreProductRequest $request)
    {
        return $this->service->create($request->validated());
    }

    public function show(int $id)
    {
        return $this->service->detail($id);
    }

    public function update(UpdateProductRequest $request, int $id)
    {
        return $this->service->update($id, $request->validated());
    }

    public function destroy(int $id)
    {
        return $this->service->delete($id);
    }
}
