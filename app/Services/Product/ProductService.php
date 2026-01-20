<?php

namespace App\Services\Product;

use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Pagination\CursorPaginator;
use App\Repositories\Product\ProductRepositoryInterface;

class ProductService implements ProductServiceInterface
{
    public function __construct(
        protected ProductRepositoryInterface $repository
    ) {}

    public function list(): CursorPaginator
    {
        return $this->repository->paginate();
    }

    public function create(array $data): Product
    {
        return DB::transaction(function () use ($data) {

            $product = $this->repository->create($data);

            if (!empty($data['categories_id'])) {
                $product->categories->sync($data['categories_id']);
            }

            return $product;
        });
    }


    public function update(Product $product, array $data): Product
    {
        return DB::transaction(function () use ($product, $data) {

            $product = $this->repository->update($product, $data);

            if (array_key_exists('category_ids', $data)) {
                $product->categories->sync($data['categories_id']);
            }

            return $product;
        });
    }


    public function delete(Product $product): bool
    {
        return $this->repository->delete($product);
    }
}
