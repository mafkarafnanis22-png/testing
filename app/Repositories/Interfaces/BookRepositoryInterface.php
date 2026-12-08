<?php

namespace App\Repositories\Interfaces;

use App\Models\Book;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface BookRepositoryInterface
{
    public function getAll(array $filters = []): LengthAwarePaginator;
    public function findById(int $id): ?Book;
    public function create(array $data): Book;
    public function update(int $id, array $data): ?Book;
    public function delete(int $id): bool;
    public function decreaseStock(int $id, int $qty = 1): bool;
    public function increaseStock(int $id, int $qty = 1): bool;
}