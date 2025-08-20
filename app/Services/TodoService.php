<?php

namespace App\Services;

use App\Http\Resources\TodoResource;
use App\Repositories\TodoRepository;
use App\Helpers\ResponseHelper;
use Illuminate\Http\Request;

class TodoService
{
    public function __construct(private TodoRepository $todos) {}

    public function listForUser(Request $request, int $userId, int $perPage)
    {
        $paginator = $this->todos->paginateForUser($userId, $request->all(), $perPage);
        return ResponseHelper::paginated($paginator, TodoResource::collection($paginator));
    }

    public function createForUser(int $userId, array $data)
    {
        $todo = $this->todos->createForUser($userId, $data);
        return ResponseHelper::success(new TodoResource($todo), 'Created', 201);
    }

    public function detailOwned(int $userId, int $id)
    {
        $todo = $this->todos->findOwnedOrFail($userId, $id);
        return ResponseHelper::success(new TodoResource($todo));
    }

    public function updateOwned(int $userId, int $id, array $data)
    {
        $todo = $this->todos->findOwnedOrFail($userId, $id);
        $todo = $this->todos->update($todo, $data);
        return ResponseHelper::success(new TodoResource($todo), 'Updated');
    }

    public function deleteOwned(int $userId, int $id)
    {
        $todo = $this->todos->findOwnedOrFail($userId, $id);
        $this->todos->delete($todo);
        return ResponseHelper::success(null, 'Deleted', 204);
    }
}
