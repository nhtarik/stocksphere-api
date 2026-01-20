<?php

namespace App\Repositories\Base;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\CursorPaginator;

abstract class BaseRepository implements BaseRepositoryInterface
{
    protected Model $model;


    public function paginate(int $perPage = 50): CursorPaginator
    {
        return $this->model
            ->orderBy('id')
            ->cursorPaginate($perPage);
    }


    public function findByid(int $id): Model
    {
        return $this->model->findOrFail($id);
    }


    public function findByName(string $name): Model
    {
        return $this->model->findOrFail($name);
    }


    public function findByStatus(string|int|bool $status): Model
    {
        return $this->model
            ->where('status', $status)
            ->orWhere('is_active', $status)
            ->cursorPaginate(50);
    }


    public function create(array $data): Model
    {
        return $this->model->create($data);
    }


    public function update(Model $model, array $data): Model
    {
        $model->update($data);

        return $model;
    }


    public function delete(Model $model): bool
    {
        return (bool) $model->delete();
    }


    public function withTrashed(): static
    {
        return $this->model->withTrashed();
    }


    public function onlyTrashed(): static
    {
        return $this->model->onlyTrashed();
    }
}
