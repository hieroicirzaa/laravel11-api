<?php

namespace App\Http\Controllers;

use App\Http\Requests\Todo\StoreTodoRequest;
use App\Http\Requests\Todo\UpdateTodoRequest;
use App\Services\TodoService;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    public function __construct(private TodoService $service) {}

    public function index(Request $request)
    {
        $perPage = $this->perPage($request);
        return $this->service->listForUser($request, (int)$request->user()->id, $perPage);
    }

    public function store(StoreTodoRequest $request)
    {
        return $this->service->createForUser((int)$request->user()->id, $request->validated());
    }

    public function show(Request $request, int $id)
    {
        return $this->service->detailOwned((int)$request->user()->id, $id);
    }

    public function update(UpdateTodoRequest $request, int $id)
    {
        return $this->service->updateOwned((int)$request->user()->id, $id, $request->validated());
    }

    public function destroy(Request $request, int $id)
    {
        return $this->service->deleteOwned((int)$request->user()->id, $id);
    }
}
