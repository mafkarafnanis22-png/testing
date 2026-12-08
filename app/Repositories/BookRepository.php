<?php

namespace App\Repositories;

use App\Models\Book;
use App\Repositories\Interfaces\BookRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Override;

class BookRepository implements BookRepositoryInterface 
{
    #[Override]
    public function getAll(array $filters = []): LengthAwarePaginator
    {
        $query = Book::with(['category', 'author']);

        if (!empty($filters['search'])) {
            $query->where('title', 'like', '%' . $filters['search'] . '%')
                  ->orWhere('isbn', 'like', '%' . $filters['search'] . '%');
        }

        if (!empty($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }

        return $query->latest()->paginate($filters['per_page'] ?? 15);
    }

    #[Override]
    public function findById(int $id): ?Book
    {
        return Book::with(['category', 'author'])->find($id);
    }

    #[Override]
    public function create(array $data): Book
    {
        return Book::create($data);
    }

    #[Override]
    public function update(int $id, array $data): ?Book
    {
        $book = $this->findById($id);
        if (!$book) return null;

        $book->update($data);
        return $book->fresh(['category', 'author']);
    }

    #[Override]
    public function delete(int $id): bool
    {
        $book = $this->findById($id);
        if (!$book) return false;

        return $book->delete();
    }

    #[Override]
    public function decreaseStock(int $id, int $qty = 1): bool
    {
        $book = $this->findById($id);
        if (!$book || $book->stock < $qty) return false;

        $book->decrement('stock', $qty);
        return true;
    }

    #[Override]
    public function increaseStock(int $id, int $qty = 1): bool
    {
        $book = $this->findById($id);
        if (!$book) return false;

        $book->increment('stock', $qty);
        return true;
    }

}