<?php

namespace App\Repositories\Base;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\CursorPaginator;

interface BaseRepositoryInterface
{
    public function paginate(int $perPage = 50): CursorPaginator;
    public function findById(int $id): Model;
    public function findByName(string $name): Model;
    public function findByStatus(string|int|bool $status): Model;
    public function create(array $data): Model;
    public function update(Model $model, array $data): Model;
    public function delete(Model $model): bool;
    public function withTrashed(): static;
    public function onlyTrashed(): static;
}
