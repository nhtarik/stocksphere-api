<?php

namespace App\Services\Product;

use App\Models\Product;
use Illuminate\Pagination\CursorPaginator;

interface ProductServiceInterface
{
    public function list(): CursorPaginator;

    public function create(array $data): Product;
    public function update(Product $product, array $data): Product;
    public function delete(Product $product): bool;
}