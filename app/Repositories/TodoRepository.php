<?php

namespace App\Repositories;

use App\Models\Todo;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class TodoRepository
{
    public function paginateForUser(int $userId, array $filters, int $perPage): LengthAwarePaginator
    {
        $query = Todo::query()
            ->with('user:id,name,email')
            ->where('user_id', $userId)
            ->latest('id');

        if (!empty($filters['search'])) {
            $search = trim($filters['search']);
            $query->where(function ($searchBy) use ($search) {
                $searchBy->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }
        if (!empty($filters['priority'])) {
            $query->where('priority', $filters['priority']);
        }
        if (!empty($filters['due_date_from'])) {
            $query->whereDate('due_date', '>=', $filters['due_date_from']);
        }
        if (!empty($filters['due_date_to'])) {
            $query->whereDate('due_date', '<=', $filters['due_date_to']);
        }

        return $query->paginate($perPage)->appends($filters);
    }

    public function createForUser(int $userId, array $data): Todo
    {
        $data['user_id'] = $userId;
        return Todo::create($data);
    }

    public function findOwnedOrFail(int $userId, int $id): Todo
    {
        return Todo::where('user_id', $userId)->findOrFail($id);
    }

    public function update(Todo $todo, array $data): Todo
    {
        $todo->update($data);
        return $todo->refresh();
    }

    public function delete(Todo $todo): void
    {
        $todo->delete();
    }
}
